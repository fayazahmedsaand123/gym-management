@php($package = $package ?? null)

<div class="row g-3">
    <div class="col-md-6">
        <label for="name" class="form-label">Package name</label>
        <input id="name" type="text" name="name" value="{{ old('name', $package?->name) }}"
               class="form-control @error('name') is-invalid @enderror" required>
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="trainer_id" class="form-label">Assigned trainer</label>
        <select id="trainer_id" name="trainer_id" class="form-select @error('trainer_id') is-invalid @enderror">
            <option value="">No specific trainer</option>
            @foreach ($trainers as $trainer)
                <option value="{{ $trainer->id }}" @selected((int) old('trainer_id', $package?->trainer_id) === $trainer->id)>
                    {{ $trainer->full_name }} @if ($trainer->specialization) - {{ $trainer->specialization }} @endif
                </option>
            @endforeach
        </select>
        @error('trainer_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="duration_days" class="form-label">Duration (days)</label>
        <input id="duration_days" type="number" name="duration_days" min="1" max="3650"
               value="{{ old('duration_days', $package?->duration_days ?? 30) }}"
               class="form-control @error('duration_days') is-invalid @enderror" required>
        @error('duration_days')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="sessions_count" class="form-label">Sessions included</label>
        <input id="sessions_count" type="number" name="sessions_count" min="1" max="1000"
               value="{{ old('sessions_count', $package?->sessions_count ?? 12) }}"
               class="form-control @error('sessions_count') is-invalid @enderror" required>
        @error('sessions_count')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="price" class="form-label">Price ({{ config('gym.currency_symbol') }})</label>
        <input id="price" type="number" name="price" min="0" step="0.01"
               value="{{ old('price', $package?->price) }}"
               class="form-control @error('price') is-invalid @enderror" required>
        @error('price')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3 d-flex align-items-end">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1"
                   @checked(old('is_active', $package?->is_active ?? true))>
            <label class="form-check-label" for="is_active">Active and available</label>
        </div>
    </div>

    <div class="col-12">
        <label for="description" class="form-label">Description</label>
        <textarea id="description" name="description" rows="4"
                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $package?->description) }}</textarea>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
