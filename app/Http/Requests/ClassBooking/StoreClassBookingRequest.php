<?php

namespace App\Http\Requests\ClassBooking;

use Illuminate\Foundation\Http\FormRequest;

class StoreClassBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasPermission('bookings.create');
    }

    public function rules(): array
    {
        return [
            'member_id' => ['required', 'integer', 'exists:members,id'],
            'class_schedule_id' => ['required', 'integer', 'exists:class_schedules,id'],
        ];
    }
}
