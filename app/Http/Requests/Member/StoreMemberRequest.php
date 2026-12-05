<?php

namespace App\Http\Requests\Member;

use App\Models\MembershipPlan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreMemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasPermission('members.create');
    }

    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', 'unique:members,email'],
            'phone' => ['required', 'string', 'max:30'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'gender' => ['nullable', 'in:male,female,other'],
            'address' => ['nullable', 'string', 'max:1000'],
            'city' => ['nullable', 'string', 'max:100'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'emergency_contact' => ['nullable', 'string', 'max:30'],
            'blood_group' => ['nullable', 'string', 'max:10'],
            'joining_date' => ['required', 'date'],
            'status' => ['required', 'in:active,inactive,expired'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'membership_plan_id' => ['nullable', 'integer', 'exists:membership_plans,id'],
            'membership_start_date' => ['nullable', 'required_with:membership_plan_id', 'date'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'payment_method' => ['nullable', 'required_with:membership_plan_id', 'in:cash,bank_transfer,card,jazzcash,easypaisa'],
            'payment_status' => ['nullable', 'required_with:membership_plan_id', 'in:paid,pending'],
            'membership_notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if (! $this->filled('membership_plan_id')) {
                return;
            }

            $plan = MembershipPlan::find($this->input('membership_plan_id'));

            if ($plan && (float) $this->input('discount', 0) > (float) $plan->price) {
                $validator->errors()->add('discount', 'The discount cannot be greater than the plan price.');
            }
        });
    }
}
