<?php

namespace App\Http\Controllers;

use App\Http\Requests\GymClass\StoreGymClassRequest;
use App\Http\Requests\GymClass\UpdateGymClassRequest;
use App\Models\ClassSchedule;
use App\Models\GymClass;
use App\Models\Trainer;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GymClassController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $status = $request->string('status')->toString();
        $type = $request->string('type')->toString();
        $trainerId = $request->integer('trainer_id');

        $classes = GymClass::query()
            ->with('trainer')
            ->withCount([
                'schedules',
                'bookings',
                'bookings as active_bookings_count' => fn ($query) => $query->whereIn('class_bookings.status', ['booked', 'attended']),
            ])
            ->search($search)
            ->when($type !== '', fn ($query) => $query->where('class_type', $type))
            ->when($trainerId, fn ($query) => $query->where('trainer_id', $trainerId))
            ->when($status === 'active', fn ($query) => $query->where('is_active', true))
            ->when($status === 'inactive', fn ($query) => $query->where('is_active', false))
            ->latest()
            ->paginate(config('gym.pagination'))
            ->withQueryString();

        return view('classes.index', [
            'classes' => $classes,
            'types' => GymClass::query()->select('class_type')->distinct()->orderBy('class_type')->pluck('class_type'),
            'trainers' => Trainer::orderBy('full_name')->get(),
            'search' => $search,
            'status' => $status,
            'type' => $type,
            'trainerId' => $trainerId,
        ]);
    }

    public function create(): View
    {
        return view('classes.create', [
            'trainers' => Trainer::active()->orderBy('full_name')->get(),
            'types' => GymClass::query()->select('class_type')->distinct()->orderBy('class_type')->pluck('class_type'),
        ]);
    }

    public function store(StoreGymClassRequest $request): RedirectResponse
    {
        $data = $this->prepareData($request->validated());
        $gymClass = GymClass::create($data);

        ActivityLogger::log('class.created', $gymClass, "Created class {$gymClass->name}");

        return redirect()->route('classes.show', $gymClass)->with('status', 'Class created successfully. Add weekly sessions to start accepting bookings.');
    }

    public function show(GymClass $gymClass): View
    {
        $gymClass->load([
            'trainer',
            'schedules' => fn ($query) => $query->withCount([
                'bookings as active_bookings_count' => fn ($query) => $query->whereIn('status', ['booked', 'attended']),
            ])->orderBy('day_of_week')->orderBy('start_time'),
            'bookings' => fn ($query) => $query->with(['member', 'schedule'])->latest('booked_at')->limit(15),
        ]);

        $stats = [
            'weekly_sessions' => $gymClass->schedules->count(),
            'active_bookings' => $gymClass->bookings()->whereIn('status', ['booked', 'attended'])->count(),
            'attended' => $gymClass->bookings()->where('status', 'attended')->count(),
            'capacity' => $gymClass->capacity,
        ];

        return view('classes.show', compact('gymClass', 'stats'));
    }

    public function schedule(): View
    {
        $schedules = ClassSchedule::query()
            ->with(['gymClass.trainer'])
            ->withCount([
                'bookings as active_bookings_count' => fn ($query) => $query->whereIn('status', ['booked', 'attended']),
            ])
            ->whereHas('gymClass', fn ($query) => $query->where('is_active', true))
            ->orderBy('start_time')
            ->get()
            ->groupBy('day_of_week');

        return view('classes.schedule', [
            'schedules' => $schedules,
            'days' => ClassSchedule::DAYS,
        ]);
    }

    public function edit(GymClass $gymClass): View
    {
        return view('classes.edit', [
            'gymClass' => $gymClass,
            'trainers' => Trainer::active()->orderBy('full_name')->get(),
            'types' => GymClass::query()->select('class_type')->distinct()->orderBy('class_type')->pluck('class_type'),
        ]);
    }

    public function update(UpdateGymClassRequest $request, GymClass $gymClass): RedirectResponse
    {
        $gymClass->update($this->prepareData($request->validated()));

        ActivityLogger::log('class.updated', $gymClass, "Updated class {$gymClass->name}");

        return redirect()->route('classes.show', $gymClass)->with('status', 'Class updated successfully.');
    }

    public function destroy(GymClass $gymClass): RedirectResponse
    {
        if ($gymClass->bookings()->exists()) {
            return back()->withErrors([
                'class' => 'This class has booking history and cannot be deleted. Deactivate it instead.',
            ]);
        }

        $gymClass->delete();

        ActivityLogger::log('class.deleted', $gymClass, "Deleted class {$gymClass->name}");

        return redirect()->route('classes.index')->with('status', 'Class deleted successfully.');
    }

    private function prepareData(array $validated): array
    {
        $validated['price'] = $validated['price'] ?? 0;
        $validated['is_active'] = (bool) ($validated['is_active'] ?? false);

        return $validated;
    }
}
