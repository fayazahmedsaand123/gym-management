<?php

namespace App\Http\Controllers;

use App\Http\Requests\DietPlan\StoreDietPlanRequest;
use App\Http\Requests\DietPlan\UpdateDietPlanRequest;
use App\Models\DietPlan;
use App\Models\Member;
use App\Models\Trainer;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DietPlanController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $status = $request->string('status')->toString();
        $trainerId = $request->integer('trainer_id');

        $base = DietPlan::query()
            ->with(['member', 'trainer'])
            ->withCount('meals')
            ->search($search)
            ->when(in_array($status, array_keys(DietPlan::STATUSES), true), fn ($query) => $query->where('status', $status))
            ->when($trainerId, fn ($query) => $query->where('trainer_id', $trainerId));

        $plans = (clone $base)
            ->latest('start_date')
            ->latest('id')
            ->paginate(config('gym.pagination'))
            ->withQueryString();

        $stats = [
            'total' => DietPlan::query()->count(),
            'active' => DietPlan::query()->where('status', 'active')->count(),
            'members' => DietPlan::query()->distinct()->count('member_id'),
            'calories' => (int) round(DietPlan::query()->whereNotNull('calories_target')->avg('calories_target') ?? 0),
        ];

        return view('diet-plans.index', [
            'plans' => $plans,
            'stats' => $stats,
            'search' => $search,
            'status' => $status,
            'trainerId' => $trainerId,
            'statuses' => DietPlan::STATUSES,
            'trainers' => Trainer::orderBy('full_name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('diet-plans.create', $this->formData());
    }

    public function store(StoreDietPlanRequest $request): RedirectResponse
    {
        $plan = DietPlan::create($request->validated());

        ActivityLogger::log(
            'diet_plan.created',
            $plan,
            "Created diet plan {$plan->name}"
        );

        return redirect()->route('diet-plans.show', $plan)->with('status', 'Diet plan created successfully.');
    }

    public function show(DietPlan $dietPlan): View
    {
        $dietPlan->load(['member', 'trainer', 'meals']);

        $stats = [
            'meals' => $dietPlan->meals->count(),
            'calories' => (int) $dietPlan->meals->sum('calories'),
            'protein' => (float) $dietPlan->meals->sum('protein'),
            'carbohydrate' => (float) $dietPlan->meals->sum('carbohydrate'),
            'fat' => (float) $dietPlan->meals->sum('fat'),
        ];

        return view('diet-plans.show', compact('dietPlan', 'stats'));
    }

    public function edit(DietPlan $dietPlan): View
    {
        return view('diet-plans.edit', array_merge($this->formData(), compact('dietPlan')));
    }

    public function update(UpdateDietPlanRequest $request, DietPlan $dietPlan): RedirectResponse
    {
        $dietPlan->update($request->validated());

        ActivityLogger::log(
            'diet_plan.updated',
            $dietPlan,
            "Updated diet plan {$dietPlan->name}"
        );

        return redirect()->route('diet-plans.show', $dietPlan)->with('status', 'Diet plan updated successfully.');
    }

    public function destroy(DietPlan $dietPlan): RedirectResponse
    {
        $name = $dietPlan->name;

        ActivityLogger::log(
            'diet_plan.deleted',
            $dietPlan,
            "Deleted diet plan {$name}"
        );

        $dietPlan->meals()->delete();
        $dietPlan->delete();

        return redirect()->route('diet-plans.index')->with('status', 'Diet plan deleted successfully.');
    }

    private function formData(): array
    {
        return [
            'members' => Member::orderBy('full_name')->get(),
            'trainers' => Trainer::orderBy('full_name')->get(),
            'statuses' => DietPlan::STATUSES,
        ];
    }
}
