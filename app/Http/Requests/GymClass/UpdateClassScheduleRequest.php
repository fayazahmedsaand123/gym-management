<?php

namespace App\Http\Requests\GymClass;

use App\Models\ClassSchedule;
use App\Models\GymClass;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class UpdateClassScheduleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasPermission('classes.update');
    }

    public function rules(): array
    {
        return [
            'day_of_week' => ['required', 'integer', 'between:1,7'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            /** @var GymClass|null $gymClass */
            $gymClass = $this->route('gymClass');
            /** @var ClassSchedule|null $schedule */
            $schedule = $this->route('classSchedule');

            if (! $gymClass || ! $schedule) {
                return;
            }

            $exists = ClassSchedule::where('gym_class_id', $gymClass->id)
                ->where('day_of_week', $this->input('day_of_week'))
                ->where('start_time', $this->input('start_time'))
                ->where('id', '!=', $schedule->id)
                ->exists();

            if ($exists) {
                $validator->errors()->add('start_time', 'This class already has a session at that day and time.');
            }
        });
    }
}
