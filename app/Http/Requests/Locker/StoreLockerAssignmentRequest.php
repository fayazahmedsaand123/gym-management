<?php

namespace App\Http\Requests\Locker;

use App\Models\Locker;
use App\Models\LockerAssignment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreLockerAssignmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasPermission('lockers.update');
    }

    public function rules(): array
    {
        return [
            'locker_id' => ['required', 'integer', 'exists:lockers,id'],
            'member_id' => ['required', 'integer', 'exists:members,id'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'price' => ['required', 'numeric', 'min:0'],
            'payment_method' => ['required', 'in:cash,bank_transfer,card,jazzcash,easypaisa'],
            'payment_status' => ['required', 'in:paid,pending'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $locker = Locker::find($this->input('locker_id'));

            if ($locker && $locker->status !== 'available') {
                $validator->errors()->add('locker_id', 'This locker is not available for assignment.');
            }

            $memberHasLocker = LockerAssignment::query()
                ->where('member_id', $this->input('member_id'))
                ->where('status', 'active')
                ->exists();

            if ($memberHasLocker) {
                $validator->errors()->add('member_id', 'This member already has an active locker assignment.');
            }
        });
    }
}
