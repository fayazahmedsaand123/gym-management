@php
    $attendance = $attendance ?? null;
    $selectedType = old('attendee_type', $attendance?->attendee_type ?? request('attendee_type', 'member'));
    $selectedMember = old('member_id', $attendance?->member_id ?? request('member_id'));
    $selectedTrainer = old('trainer_id', $attendance?->trainer_id ?? request('trainer_id'));
    $selectedStaff = old('staff_id', $attendance?->staff_id ?? request('staff_id'));
    $dateValue = old('attendance_date', $attendance?->attendance_date?->toDateString() ?? ($defaultDate ?? today()->toDateString()));
    $checkInValue = old('check_in_time', $attendance?->check_in?->format('H:i') ?? ($defaultTime ?? now()->format('H:i')));
    $checkOutValue = old('check_out_time', $attendance?->check_out?->format('H:i'));
@endphp

<div class="row g-3">
    <div class="col-md-4">
        <label for="attendee_type" class="form-label">Attendee type</label>
        <select id="attendee_type" name="attendee_type"
                class="form-select @error('attendee_type') is-invalid @enderror" required>
            @foreach (\App\Models\Attendance::TYPES as $value => $label)
                <option value="{{ $value }}" @selected($selectedType === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('attendee_type')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="attendance_date" class="form-label">Attendance date</label>
        <input id="attendance_date" type="date" name="attendance_date" value="{{ $dateValue }}"
               class="form-control @error('attendance_date') is-invalid @enderror" required>
        @error('attendance_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-2">
        <label for="check_in_time" class="form-label">Check in</label>
        <input id="check_in_time" type="time" name="check_in_time" value="{{ $checkInValue }}"
               class="form-control @error('check_in_time') is-invalid @enderror" required>
        @error('check_in_time')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-2">
        <label for="check_out_time" class="form-label">Check out</label>
        <input id="check_out_time" type="time" name="check_out_time" value="{{ $checkOutValue }}"
               class="form-control @error('check_out_time') is-invalid @enderror">
        @error('check_out_time')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12" data-attendee-group="member" @class(['d-none' => $selectedType !== 'member'])>
        <label for="member_id" class="form-label">Member</label>
        <select id="member_id" name="member_id" class="form-select @error('member_id') is-invalid @enderror">
            <option value="">Select a member</option>
            @foreach ($members as $member)
                <option value="{{ $member->id }}" @selected((int) $selectedMember === $member->id)>
                    {{ $member->full_name }} - {{ $member->member_code }} ({{ $member->phone }})
                </option>
            @endforeach
        </select>
        @error('member_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        @if ($members->isEmpty())
            <div class="small text-danger mt-1">No active members available.</div>
        @endif
    </div>

    <div class="col-12" data-attendee-group="trainer" @class(['d-none' => $selectedType !== 'trainer'])>
        <label for="trainer_id" class="form-label">Trainer</label>
        <select id="trainer_id" name="trainer_id" class="form-select @error('trainer_id') is-invalid @enderror">
            <option value="">Select a trainer</option>
            @foreach ($trainers as $trainer)
                <option value="{{ $trainer->id }}" @selected((int) $selectedTrainer === $trainer->id)>
                    {{ $trainer->full_name }} - {{ $trainer->trainer_code }}
                    @if ($trainer->specialization)
                        ({{ $trainer->specialization }})
                    @endif
                </option>
            @endforeach
        </select>
        @error('trainer_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        @if ($trainers->isEmpty())
            <div class="small text-danger mt-1">No active trainers available.</div>
        @endif
    </div>

    <div class="col-12" data-attendee-group="staff" @class(['d-none' => $selectedType !== 'staff'])>
        <label for="staff_id" class="form-label">Staff member</label>
        <select id="staff_id" name="staff_id" class="form-select @error('staff_id') is-invalid @enderror">
            <option value="">Select a staff member</option>
            @foreach ($staff as $staffMember)
                <option value="{{ $staffMember->id }}" @selected((int) $selectedStaff === $staffMember->id)>
                    {{ $staffMember->name }} - {{ $staffMember->staff_code }}
                    @if ($staffMember->designation)
                        ({{ $staffMember->designation }})
                    @endif
                </option>
            @endforeach
        </select>
        @error('staff_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        @if ($staff->isEmpty())
            <div class="small text-danger mt-1">No active staff available.</div>
        @endif
    </div>

    <div class="col-md-6">
        <label for="status" class="form-label">Status</label>
        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
            @foreach (\App\Models\Attendance::STATUSES as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $attendance?->status ?? 'present') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="method" class="form-label">Check-in method</label>
        <select id="method" name="method" class="form-select @error('method') is-invalid @enderror" required>
            @foreach (\App\Models\Attendance::METHODS as $value => $label)
                <option value="{{ $value }}" @selected(old('method', $attendance?->method ?? 'manual') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('method')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="notes" class="form-label">Notes</label>
        <textarea id="notes" name="notes" rows="3"
                  class="form-control @error('notes') is-invalid @enderror"
                  placeholder="Optional notes about this attendance record">{{ old('notes', $attendance?->notes) }}</textarea>
        @error('notes')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const typeSelect = document.getElementById('attendee_type');

            if (!typeSelect) {
                return;
            }

            const groups = document.querySelectorAll('[data-attendee-group]');

            const syncGroups = function () {
                groups.forEach(function (group) {
                    const active = group.dataset.attendeeGroup === typeSelect.value;
                    group.classList.toggle('d-none', !active);
                    group.querySelectorAll('select').forEach(function (select) {
                        select.disabled = !active;
                    });
                });
            };

            typeSelect.addEventListener('change', syncGroups);
            syncGroups();
        });
    </script>
@endpush
