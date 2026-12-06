@php($measurement = $measurement ?? null)

<div class="row g-3">
    <div class="col-md-6">
        <label for="member_id" class="form-label">Member</label>
        <select id="member_id" name="member_id" class="form-select @error('member_id') is-invalid @enderror" required>
            <option value="">Select a member</option>
            @foreach ($members as $member)
                <option value="{{ $member->id }}" @selected((int) old('member_id', $measurement?->member_id ?? request('member_id')) === $member->id)>
                    {{ $member->full_name }} - {{ $member->member_code }} ({{ $member->phone }})
                </option>
            @endforeach
        </select>
        @error('member_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="measurement_date" class="form-label">Measurement date</label>
        <input id="measurement_date" type="date" name="measurement_date"
               value="{{ old('measurement_date', $measurement?->measurement_date?->toDateString() ?? today()->toDateString()) }}"
               class="form-control @error('measurement_date') is-invalid @enderror" required>
        @error('measurement_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="weight_kg" class="form-label">Weight (kg)</label>
        <input id="weight_kg" type="number" name="weight_kg" min="1" max="500" step="0.01"
               value="{{ old('weight_kg', $measurement?->weight_kg) }}"
               class="form-control @error('weight_kg') is-invalid @enderror" required>
        @error('weight_kg')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="height_cm" class="form-label">Height (cm)</label>
        <input id="height_cm" type="number" name="height_cm" min="50" max="300" step="0.01"
               value="{{ old('height_cm', $measurement?->height_cm) }}"
               class="form-control @error('height_cm') is-invalid @enderror" required>
        @error('height_cm')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="body_fat_percentage" class="form-label">Body fat (%)</label>
        <input id="body_fat_percentage" type="number" name="body_fat_percentage" min="0" max="100" step="0.01"
               value="{{ old('body_fat_percentage', $measurement?->body_fat_percentage) }}"
               class="form-control @error('body_fat_percentage') is-invalid @enderror">
        @error('body_fat_percentage')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3 d-flex align-items-end">
        <div class="alert alert-info small py-2 px-3 mb-0 w-100">
            BMI is calculated automatically from weight and height.
        </div>
    </div>

    <div class="col-12">
        <hr class="my-1">
        <h3 class="chart-title mb-0">Circumference measurements</h3>
    </div>

    <div class="col-md-4">
        <label for="chest_cm" class="form-label">Chest (cm)</label>
        <input id="chest_cm" type="number" name="chest_cm" min="0" max="500" step="0.01"
               value="{{ old('chest_cm', $measurement?->chest_cm) }}"
               class="form-control @error('chest_cm') is-invalid @enderror">
        @error('chest_cm')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="waist_cm" class="form-label">Waist (cm)</label>
        <input id="waist_cm" type="number" name="waist_cm" min="0" max="500" step="0.01"
               value="{{ old('waist_cm', $measurement?->waist_cm) }}"
               class="form-control @error('waist_cm') is-invalid @enderror">
        @error('waist_cm')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="hips_cm" class="form-label">Hips (cm)</label>
        <input id="hips_cm" type="number" name="hips_cm" min="0" max="500" step="0.01"
               value="{{ old('hips_cm', $measurement?->hips_cm) }}"
               class="form-control @error('hips_cm') is-invalid @enderror">
        @error('hips_cm')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="arms_cm" class="form-label">Arms (cm)</label>
        <input id="arms_cm" type="number" name="arms_cm" min="0" max="500" step="0.01"
               value="{{ old('arms_cm', $measurement?->arms_cm) }}"
               class="form-control @error('arms_cm') is-invalid @enderror">
        @error('arms_cm')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="thighs_cm" class="form-label">Thighs (cm)</label>
        <input id="thighs_cm" type="number" name="thighs_cm" min="0" max="500" step="0.01"
               value="{{ old('thighs_cm', $measurement?->thighs_cm) }}"
               class="form-control @error('thighs_cm') is-invalid @enderror">
        @error('thighs_cm')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="notes" class="form-label">Notes</label>
        <textarea id="notes" name="notes" rows="3"
                  class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $measurement?->notes) }}</textarea>
        @error('notes')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
