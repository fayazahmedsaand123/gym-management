@php($staff = $staff ?? null)

<div class="row g-3">
    <div class="col-md-6">
        <label for="name" class="form-label">Full name</label>
        <input id="name" type="text" name="name" value="{{ old('name', $staff?->name) }}"
               class="form-control @error('name') is-invalid @enderror" required>
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="phone" class="form-label">Phone number</label>
        <input id="phone" type="text" name="phone" value="{{ old('phone', $staff?->phone) }}"
               class="form-control @error('phone') is-invalid @enderror" required>
        @error('phone')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="email" class="form-label">Email address</label>
        <input id="email" type="email" name="email" value="{{ old('email', $staff?->email) }}"
               class="form-control @error('email') is-invalid @enderror">
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="designation" class="form-label">Designation</label>
        <input id="designation" type="text" name="designation" value="{{ old('designation', $staff?->designation) }}"
               class="form-control @error('designation') is-invalid @enderror"
               placeholder="e.g. Front Desk Manager" required>
        @error('designation')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="salary" class="form-label">Salary ({{ config('gym.currency_symbol') }})</label>
        <input id="salary" type="number" name="salary" min="0" step="0.01"
               value="{{ old('salary', $staff?->salary) }}"
               class="form-control @error('salary') is-invalid @enderror">
        @error('salary')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="joining_date" class="form-label">Joining date</label>
        <input id="joining_date" type="date" name="joining_date"
               value="{{ old('joining_date', $staff?->joining_date?->format('Y-m-d') ?? today()->format('Y-m-d')) }}"
               class="form-control @error('joining_date') is-invalid @enderror" required>
        @error('joining_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="status" class="form-label">Status</label>
        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
            <option value="active" @selected(old('status', $staff?->status ?? 'active') === 'active')>Active</option>
            <option value="inactive" @selected(old('status', $staff?->status) === 'inactive')>Inactive</option>
        </select>
        @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="user_id" class="form-label">Linked user account</label>
        <select id="user_id" name="user_id" class="form-select @error('user_id') is-invalid @enderror">
            <option value="">No user account</option>
            @foreach ($users as $user)
                <option value="{{ $user->id }}" @selected((string) old('user_id', $staff?->user_id) === (string) $user->id)>
                    {{ $user->name }} ({{ $user->email }})
                </option>
            @endforeach
        </select>
        <div class="form-text">Optional. Link this staff profile to a login account for attendance and access tracking.</div>
        @error('user_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
