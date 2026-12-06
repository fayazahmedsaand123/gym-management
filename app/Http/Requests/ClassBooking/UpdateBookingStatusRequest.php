<?php

namespace App\Http\Requests\ClassBooking;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBookingStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasPermission('bookings.update');
    }

    public function rules(): array
    {
        return [
            'status' => ['required', 'in:booked,cancelled,attended,waitlisted,no_show'],
        ];
    }
}
