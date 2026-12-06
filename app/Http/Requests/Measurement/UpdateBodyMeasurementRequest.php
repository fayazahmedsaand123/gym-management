<?php

namespace App\Http\Requests\Measurement;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBodyMeasurementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasPermission('measurements.update');
    }

    public function rules(): array
    {
        return [
            'member_id' => [
                'required',
                'integer',
                'exists:members,id',
                Rule::unique('body_measurements')
                    ->where(function ($query) {
                        return $query->where('member_id', $this->input('member_id'))
                            ->where('measurement_date', $this->input('measurement_date'));
                    })
                    ->ignore($this->route('measurement')),
            ],
            'measurement_date' => ['required', 'date'],
            'weight_kg' => ['required', 'numeric', 'min:1', 'max:500'],
            'height_cm' => ['required', 'numeric', 'min:50', 'max:300'],
            'chest_cm' => ['nullable', 'numeric', 'min:0', 'max:500'],
            'waist_cm' => ['nullable', 'numeric', 'min:0', 'max:500'],
            'hips_cm' => ['nullable', 'numeric', 'min:0', 'max:500'],
            'arms_cm' => ['nullable', 'numeric', 'min:0', 'max:500'],
            'thighs_cm' => ['nullable', 'numeric', 'min:0', 'max:500'],
            'body_fat_percentage' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'member_id.unique' => 'A measurement already exists for this member on that date.',
        ];
    }
}
