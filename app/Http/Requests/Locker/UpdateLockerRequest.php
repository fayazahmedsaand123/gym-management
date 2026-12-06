<?php

namespace App\Http\Requests\Locker;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateLockerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasPermission('lockers.update');
    }

    public function rules(): array
    {
        return [
            'locker_number' => [
                'required',
                'string',
                'max:100',
                Rule::unique('lockers', 'locker_number')->ignore($this->route('locker')),
            ],
            'location' => ['nullable', 'string', 'max:255'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', 'in:available,occupied,reserved,maintenance'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
