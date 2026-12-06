@php($member = $member ?? null)

<div class="row g-3">
    <div class="col-md-6">
        <label for="full_name" class="form-label">Full name</label>
        <input id="full_name" type="text" name="full_name" value="{{ old('full_name', $member?->full_name) }}"
               class="form-control @error('full_name') is-invalid @enderror" required>
        @error('full_name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="phone" class="form-label">Phone number</label>
        <input id="phone" type="text" name="phone" value="{{ old('phone', $member?->phone) }}"
               class="form-control @error('phone') is-invalid @enderror" required>
        @error('phone')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="email" class="form-label">Email address</label>
        <input id="email" type="email" name="email" value="{{ old('email', $member?->email) }}"
               class="form-control @error('email') is-invalid @enderror">
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="gender" class="form-label">Gender</label>
        <select id="gender" name="gender" class="form-select @error('gender') is-invalid @enderror">
            <option value="">Select</option>
            <option value="male" @selected(old('gender', $member?->gender) === 'male')>Male</option>
            <option value="female" @selected(old('gender', $member?->gender) === 'female')>Female</option>
            <option value="other" @selected(old('gender', $member?->gender) === 'other')>Other</option>
        </select>
        @error('gender')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="date_of_birth" class="form-label">Date of birth</label>
        <input id="date_of_birth" type="date" name="date_of_birth"
               value="{{ old('date_of_birth', $member?->date_of_birth?->format('Y-m-d')) }}"
               class="form-control @error('date_of_birth') is-invalid @enderror">
        @error('date_of_birth')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="joining_date" class="form-label">Joining date</label>
        <input id="joining_date" type="date" name="joining_date"
               value="{{ old('joining_date', $member?->joining_date?->format('Y-m-d') ?? today()->format('Y-m-d')) }}"
               class="form-control @error('joining_date') is-invalid @enderror" required>
        @error('joining_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="status" class="form-label">Member status</label>
        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
            <option value="active" @selected(old('status', $member?->status ?? 'active') === 'active')>Active</option>
            <option value="inactive" @selected(old('status', $member?->status) === 'inactive')>Inactive</option>
            <option value="expired" @selected(old('status', $member?->status) === 'expired')>Expired</option>
        </select>
        @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="blood_group" class="form-label">Blood group</label>
        <input id="blood_group" type="text" name="blood_group" value="{{ old('blood_group', $member?->blood_group) }}"
               class="form-control @error('blood_group') is-invalid @enderror" placeholder="e.g. O+">
        @error('blood_group')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="city" class="form-label">City</label>
        <input id="city" type="text" name="city" value="{{ old('city', $member?->city) }}"
               class="form-control @error('city') is-invalid @enderror">
        @error('city')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="emergency_contact" class="form-label">Emergency contact</label>
        <input id="emergency_contact" type="text" name="emergency_contact"
               value="{{ old('emergency_contact', $member?->emergency_contact) }}"
               class="form-control @error('emergency_contact') is-invalid @enderror">
        @error('emergency_contact')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="address" class="form-label">Address</label>
        <textarea id="address" name="address" rows="2"
                  class="form-control @error('address') is-invalid @enderror">{{ old('address', $member?->address) }}</textarea>
        @error('address')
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
        @if ($member?->photo_url)
            <div class="d-flex align-items-center gap-2 mt-2">
                <span class="avatar-circle"><img src="{{ $member->photo_url }}" alt="{{ $member->full_name }}"></span>
                <span class="small text-muted">Leave blank to keep the current photo.</span>
            </div>
        @endif
    </div>

    <div class="col-md-6">
        <label for="notes" class="form-label">Notes</label>
        <textarea id="notes" name="notes" rows="2"
                  class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $member?->notes) }}</textarea>
        @error('notes')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
