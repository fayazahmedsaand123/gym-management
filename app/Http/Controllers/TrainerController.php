<?php

namespace App\Http\Controllers;

use App\Http\Requests\Trainer\StoreTrainerRequest;
use App\Http\Requests\Trainer\UpdateTrainerRequest;
use App\Models\Trainer;
use App\Services\ActivityLogger;
use App\Services\ReferenceGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TrainerController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $status = $request->string('status')->toString();

        $trainers = Trainer::query()
            ->withCount([
                'trainingPackages',
                'gymClasses',
                'memberPackages as active_members_count' => fn ($query) => $query->active(),
            ])
            ->search($search)
            ->when(in_array($status, ['active', 'inactive'], true), fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(config('gym.pagination'))
            ->withQueryString();

        return view('trainers.index', [
            'trainers' => $trainers,
            'search' => $search,
            'status' => $status,
        ]);
    }

    public function create(): View
    {
        return view('trainers.create');
    }

    public function store(StoreTrainerRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['trainer_code'] = ReferenceGenerator::trainerCode();

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('trainers', 'public');
        }

        $trainer = Trainer::create($data);

        ActivityLogger::log('trainer.created', $trainer, "Created trainer {$trainer->full_name}");

        return redirect()->route('trainers.show', $trainer)->with('status', 'Trainer created successfully.');
    }

    public function show(Trainer $trainer): View
    {
        $trainer->load([
            'trainingPackages' => fn ($query) => $query->withCount([
                'assignments as active_members_count' => fn ($query) => $query->active(),
            ])->latest(),
            'memberPackages' => fn ($query) => $query->with(['member', 'package'])->latest('start_date')->limit(15),
            'gymClasses' => fn ($query) => $query->latest(),
        ]);

        $stats = [
            'active_members' => $trainer->memberPackages()->active()->count(),
            'packages' => $trainer->trainingPackages()->count(),
            'classes' => $trainer->gymClasses()->count(),
            'sessions_used' => $trainer->memberPackages()->sum('used_sessions'),
        ];

        return view('trainers.show', compact('trainer', 'stats'));
    }

    public function edit(Trainer $trainer): View
    {
        return view('trainers.edit', compact('trainer'));
    }

    public function update(UpdateTrainerRequest $request, Trainer $trainer): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('photo')) {
            if ($trainer->photo && ! Str::startsWith($trainer->photo, ['http://', 'https://'])) {
                Storage::disk('public')->delete($trainer->photo);
            }

            $data['photo'] = $request->file('photo')->store('trainers', 'public');
        }

        $trainer->update($data);

        ActivityLogger::log('trainer.updated', $trainer, "Updated trainer {$trainer->full_name}");

        return redirect()->route('trainers.show', $trainer)->with('status', 'Trainer updated successfully.');
    }

    public function destroy(Trainer $trainer): RedirectResponse
    {
        if ($trainer->memberPackages()->active()->exists()) {
            return back()->withErrors([
                'trainer' => 'This trainer has active member packages and cannot be deleted.',
            ]);
        }

        $trainer->delete();

        ActivityLogger::log('trainer.deleted', $trainer, "Deleted trainer {$trainer->full_name}");

        return redirect()->route('trainers.index')->with('status', 'Trainer deleted successfully.');
    }
}
