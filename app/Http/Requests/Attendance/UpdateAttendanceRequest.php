<?php

namespace App\Http\Requests\Attendance;

use App\Models\Attendance;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class UpdateAttendanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasPermission('attendance.update');
    }

    public function rules(): array
    {
        return [
            'attendee_type' => ['required', 'in:member,trainer,staff'],
            'member_id' => ['nullable', 'required_if:attendee_type,member', 'integer', 'exists:members,id'],
            'trainer_id' => ['nullable', 'required_if:attendee_type,trainer', 'integer', 'exists:trainers,id'],
            'staff_id' => ['nullable', 'required_if:attendee_type,staff', 'integer', 'exists:staff,id'],
            'attendance_date' => ['required', 'date'],
            'check_in_time' => ['required', 'date_format:H:i'],
            'check_out_time' => ['nullable', 'date_format:H:i', 'after:check_in_time'],
            'status' => ['required', 'in:present,late,absent,half_day'],
            'method' => ['required', 'in:manual,barcode,qr'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $attendee = $this->attendee();

            if (! $attendee) {
                return;
            }

            [$field, $id] = $attendee;
            $currentId = $this->route('attendance')?->id;

            $exists = Attendance::query()
                ->where('attendee_type', $this->input('attendee_type'))
                ->where($field, $id)
                ->whereDate('attendance_date', $this->input('attendance_date'))
                ->when($currentId, fn ($query) => $query->whereKeyNot($currentId))
                ->exists();

            if ($exists) {
                $validator->errors()->add(
                    'attendee_type',
                    'This person already has attendance recorded for the selected date.'
                );
            }
        });
    }

    /**
     * @return array{0: string, 1: int}|null
     */
    protected function attendee(): ?array
    {
        return match ($this->input('attendee_type')) {
            'member' => $this->input('member_id') ? ['member_id', (int) $this->input('member_id')] : null,
            'trainer' => $this->input('trainer_id') ? ['trainer_id', (int) $this->input('trainer_id')] : null,
            'staff' => $this->input('staff_id') ? ['staff_id', (int) $this->input('staff_id')] : null,
            default => null,
        };
    }
}
