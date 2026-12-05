<?php

namespace App\Http\Requests\Member;

use App\Models\MembershipPlan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class RenewMembershipRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasPermission('members.update');
    }

    public function rules(): array
    {
        return [
            'membership_plan_id' => ['required', 'integer', 'exists:membership_plans,id'],
            'start_date' => ['required', 'date'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'payment_method' => ['required', 'in:cash,bank_transfer,card,jazzcash,easypaisa'],
            'payment_status' => ['required', 'in:paid,pending'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $plan = MembershipPlan::find($this->input('membership_plan_id'));

            if ($plan && (float) $this->input('discount', 0) > (float) $plan->price) {
                $validator->errors()->add('discount', 'The discount cannot be greater than the plan price.');
            }
        });
    }
}
