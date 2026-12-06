<?php

namespace App\Http\Requests\DietPlan;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDietPlanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasPermission('diet_plans.update');
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'member_id' => ['required', 'integer', 'exists:members,id'],
            'trainer_id' => ['nullable', 'integer', 'exists:trainers,id'],
            'goal' => ['nullable', 'string', 'max:255'],
            'meals_per_day' => ['required', 'integer', 'min:1', 'max:10'],
            'calories_target' => ['nullable', 'integer', 'min:0', 'max:20000'],
            'protein_target' => ['nullable', 'numeric', 'min:0', 'max:10000'],
            'carbohydrate_target' => ['nullable', 'numeric', 'min:0', 'max:10000'],
            'fat_target' => ['nullable', 'numeric', 'min:0', 'max:10000'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'status' => ['required', 'in:active,completed,cancelled'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
