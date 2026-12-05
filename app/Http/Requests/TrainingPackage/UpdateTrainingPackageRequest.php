<?php

namespace App\Http\Requests\TrainingPackage;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTrainingPackageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasPermission('training_packages.update');
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'trainer_id' => ['nullable', 'integer', 'exists:trainers,id'],
            'duration_days' => ['required', 'integer', 'min:1', 'max:3650'],
            'sessions_count' => ['required', 'integer', 'min:1', 'max:1000'],
            'price' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string', 'max:2000'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
