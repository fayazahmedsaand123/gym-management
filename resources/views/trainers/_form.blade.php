@php($trainer = $trainer ?? null)

<div class="row g-3">
    <div class="col-md-6">
        <label for="full_name" class="form-label">Full name</label>
        <input id="full_name" type="text" name="full_name" value="{{ old('full_name', $trainer?->full_name) }}"
               class="form-control @error('full_name') is-invalid @enderror" required>
        @error('full_name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="phone" class="form-label">Phone number</label>
        <input id="phone" type="text" name="phone" value="{{ old('phone', $trainer?->phone) }}"
               class="form-control @error('phone') is-invalid @enderror" required>
        @error('phone')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="email" class="form-label">Email address</label>
        <input id="email" type="email" name="email" value="{{ old('email', $trainer?->email) }}"
               class="form-control @error('email') is-invalid @enderror">
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="specialization" class="form-label">Specialization</label>
        <input id="specialization" type="text" name="specialization"
               value="{{ old('specialization', $trainer?->specialization) }}"
               class="form-control @error('specialization') is-invalid @enderror"
               placeholder="e.g. Strength and conditioning">
        @error('specialization')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="qualification" class="form-label">Qualification</label>
        <input id="qualification" type="text" name="qualification"
               value="{{ old('qualification', $trainer?->qualification) }}"
               class="form-control @error('qualification') is-invalid @enderror">
        @error('qualification')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="experience_years" class="form-label">Experience (years)</label>
        <input id="experience_years" type="number" name="experience_years" min="0" max="60"
               value="{{ old('experience_years', $trainer?->experience_years) }}"
               class="form-control @error('experience_years') is-invalid @enderror">
        @error('experience_years')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="salary" class="form-label">Salary ({{ config('gym.currency_symbol') }})</label>
        <input id="salary" type="number" name="salary" min="0" step="0.01"
               value="{{ old('salary', $trainer?->salary) }}"
               class="form-control @error('salary') is-invalid @enderror">
        @error('salary')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="joining_date" class="form-label">Joining date</label>
        <input id="joining_date" type="date" name="joining_date"
               value="{{ old('joining_date', $trainer?->joining_date?->format('Y-m-d') ?? today()->format('Y-m-d')) }}"
               class="form-control @error('joining_date') is-invalid @enderror" required>
        @error('joining_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="working_hours" class="form-label">Working hours</label>
        <input id="working_hours" type="text" name="working_hours"
               value="{{ old('working_hours', $trainer?->working_hours) }}"
               class="form-control @error('working_hours') is-invalid @enderror"
               placeholder="e.g. 06:00 - 14:00">
        @error('working_hours')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="status" class="form-label">Status</label>
        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
            <option value="active" @selected(old('status', $trainer?->status ?? 'active') === 'active')>Active</option>
            <option value="inactive" @selected(old('status', $trainer?->status) === 'inactive')>Inactive</option>
        </select>
        @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="photo" class="form-label">Photo</label>
        <input id="photo" type="file" name="photo" accept="image/*"
               class="form-control @error('photo') is-invalid @enderror">
        @error('photo')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        @if ($trainer?->photo_url)
            <div class="d-flex align-items-center gap-2 mt-2">
                <span class="avatar-circle"><img src="{{ $trainer->photo_url }}" alt="{{ $trainer->full_name }}"></span>
                <span class="small text-muted">Leave blank to keep the current photo.</span>
            </div>
        @endif
    </div>

    <div class="col-md-6">
        <label for="bio" class="form-label">Bio</label>
        <textarea id="bio" name="bio" rows="2"
                  class="form-control @error('bio') is-invalid @enderror">{{ old('bio', $trainer?->bio) }}</textarea>
        @error('bio')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
