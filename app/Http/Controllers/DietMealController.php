<?php

namespace App\Http\Controllers;

use App\Http\Requests\DietPlan\StoreDietMealRequest;
use App\Http\Requests\DietPlan\UpdateDietMealRequest;
use App\Models\DietMeal;
use App\Models\DietPlan;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;

class DietMealController extends Controller
{
    public function store(StoreDietMealRequest $request, DietPlan $dietPlan): RedirectResponse
    {
        $data = $request->validated();

        if (empty($data['sort_order'])) {
            $data['sort_order'] = ((int) $dietPlan->meals()->max('sort_order')) + 1;
        }

        $meal = $dietPlan->meals()->create($data);

        ActivityLogger::log(
            'diet_meal.created',
            $meal,
            "Added {$meal->meal_name} to {$dietPlan->name}"
        );

        return redirect()
            ->route('diet-plans.show', $dietPlan)
            ->with('status', 'Meal added successfully.');
    }

    public function update(
        UpdateDietMealRequest $request,
        DietPlan $dietPlan,
        DietMeal $dietMeal
    ): RedirectResponse {
        $this->ensureMealBelongsToPlan($dietPlan, $dietMeal);

        $dietMeal->update($request->validated());

        ActivityLogger::log(
            'diet_meal.updated',
            $dietMeal,
            "Updated {$dietMeal->meal_name} in {$dietPlan->name}"
        );

        return redirect()
            ->route('diet-plans.show', $dietPlan)
            ->with('status', 'Meal updated successfully.');
    }

    public function destroy(DietPlan $dietPlan, DietMeal $dietMeal): RedirectResponse
    {
        $this->ensureMealBelongsToPlan($dietPlan, $dietMeal);

        ActivityLogger::log(
            'diet_meal.deleted',
            $dietMeal,
            "Deleted {$dietMeal->meal_name} from {$dietPlan->name}"
        );

        $dietMeal->delete();

        return redirect()
            ->route('diet-plans.show', $dietPlan)
            ->with('status', 'Meal removed successfully.');
    }

    private function ensureMealBelongsToPlan(DietPlan $dietPlan, DietMeal $dietMeal): void
    {
        abort_unless($dietMeal->diet_plan_id === $dietPlan->id, 404);
    }
}
