<?php

namespace App\Http\Controllers;

use App\Http\Requests\TrainingPackage\StoreTrainingPackageRequest;
use App\Http\Requests\TrainingPackage\UpdateTrainingPackageRequest;
use App\Models\Trainer;
use App\Models\TrainingPackage;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrainingPackageController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $status = $request->string('status')->toString();
        $trainerId = $request->integer('trainer_id');

        $packages = TrainingPackage::query()
            ->with('trainer')
            ->withCount([
                'assignments as active_members_count' => fn ($query) => $query->active(),
                'assignments as total_sold_count',
            ])
            ->withSum('assignments as revenue', 'price')
            ->search($search)
            ->when($trainerId, fn ($query) => $query->where('trainer_id', $trainerId))
            ->when($status === 'active', fn ($query) => $query->where('is_active', true))
            ->when($status === 'inactive', fn ($query) => $query->where('is_active', false))
            ->latest()
            ->paginate(config('gym.pagination'))
            ->withQueryString();

        return view('training-packages.index', [
            'packages' => $packages,
            'trainers' => Trainer::orderBy('full_name')->get(),
            'search' => $search,
            'status' => $status,
            'trainerId' => $trainerId,
        ]);
    }

    public function create(): View
    {
        return view('training-packages.create', [
            'trainers' => Trainer::active()->orderBy('full_name')->get(),
        ]);
    }

    public function store(StoreTrainingPackageRequest $request): RedirectResponse
    {
        $data = $this->prepareData($request->validated());
        $package = TrainingPackage::create($data);

        ActivityLogger::log('training_package.created', $package, "Created training package {$package->name}");

        return redirect()->route('training-packages.show', $package)->with('status', 'Training package created successfully.');
    }

    public function show(TrainingPackage $trainingPackage): View
    {
        $trainingPackage->load([
            'trainer',
            'assignments' => fn ($query) => $query->with('member')->latest('start_date')->limit(20),
        ]);

        $stats = [
            'active_members' => $trainingPackage->assignments()->active()->count(),
            'total_sold' => $trainingPackage->assignments()->count(),
            'revenue' => $trainingPackage->assignments()->sum('price'),
            'sessions_used' => $trainingPackage->assignments()->sum('used_sessions'),
        ];

        return view('training-packages.show', [
            'package' => $trainingPackage,
            'stats' => $stats,
        ]);
    }

    public function edit(TrainingPackage $trainingPackage): View
    {
        return view('training-packages.edit', [
            'package' => $trainingPackage,
            'trainers' => Trainer::active()->orderBy('full_name')->get(),
        ]);
    }

    public function update(UpdateTrainingPackageRequest $request, TrainingPackage $trainingPackage): RedirectResponse
    {
        $trainingPackage->update($this->prepareData($request->validated()));

        ActivityLogger::log('training_package.updated', $trainingPackage, "Updated training package {$trainingPackage->name}");

        return redirect()->route('training-packages.show', $trainingPackage)->with('status', 'Training package updated successfully.');
    }

    public function destroy(TrainingPackage $trainingPackage): RedirectResponse
    {
        if ($trainingPackage->assignments()->exists()) {
            return back()->withErrors([
                'package' => 'This package has assignments and cannot be deleted. Deactivate it instead.',
            ]);
        }

        $trainingPackage->delete();

        ActivityLogger::log('training_package.deleted', $trainingPackage, "Deleted training package {$trainingPackage->name}");

        return redirect()->route('training-packages.index')->with('status', 'Training package deleted successfully.');
    }

    private function prepareData(array $validated): array
    {
        $validated['is_active'] = (bool) ($validated['is_active'] ?? false);

        return $validated;
    }
}
