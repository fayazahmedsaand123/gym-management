<?php

namespace App\Http\Requests\Locker;

use Illuminate\Foundation\Http\FormRequest;

class StoreLockerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasPermission('lockers.create');
    }

    public function rules(): array
    {
        return [
            'locker_number' => ['required', 'string', 'max:100', 'unique:lockers,locker_number'],
            'location' => ['nullable', 'string', 'max:255'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', 'in:available,occupied,reserved,maintenance'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
