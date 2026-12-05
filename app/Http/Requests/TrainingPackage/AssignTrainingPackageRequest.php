<?php

namespace App\Http\Requests\TrainingPackage;

use App\Models\TrainingPackage;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class AssignTrainingPackageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasPermission('training_packages.create');
    }

    public function rules(): array
    {
        return [
            'training_package_id' => ['required', 'integer', 'exists:training_packages,id'],
            'trainer_id' => ['nullable', 'integer', 'exists:trainers,id'],
            'start_date' => ['required', 'date'],
            'total_sessions' => ['nullable', 'integer', 'min:1', 'max:1000'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'payment_method' => ['required', 'in:cash,bank_transfer,card,jazzcash,easypaisa'],
            'payment_status' => ['required', 'in:paid,pending'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $package = TrainingPackage::find($this->input('training_package_id'));

            if (! $package) {
                return;
            }

            if (! $package->is_active) {
                $validator->errors()->add('training_package_id', 'This training package is not active.');
            }

            if ((float) $this->input('discount', 0) > (float) $package->price) {
                $validator->errors()->add('discount', 'The discount cannot be greater than the package price.');
            }
        });
    }
}
