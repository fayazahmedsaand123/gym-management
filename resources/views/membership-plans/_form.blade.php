@php($plan = $plan ?? null)

<div class="row g-3">
    <div class="col-md-6">
        <label for="name" class="form-label">Plan name</label>
        <input id="name" type="text" name="name" value="{{ old('name', $plan?->name) }}"
               class="form-control @error('name') is-invalid @enderror" required>
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="duration_days" class="form-label">Duration (days)</label>
        <input id="duration_days" type="number" name="duration_days" min="1" max="3650"
               value="{{ old('duration_days', $plan?->duration_days ?? 30) }}"
               class="form-control @error('duration_days') is-invalid @enderror" required>
        @error('duration_days')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="price" class="form-label">Price ({{ config('gym.currency_symbol') }})</label>
        <input id="price" type="number" name="price" min="0" step="0.01"
               value="{{ old('price', $plan?->price) }}"
               class="form-control @error('price') is-invalid @enderror" required>
        @error('price')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="description" class="form-label">Description</label>
        <textarea id="description" name="description" rows="3"
                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $plan?->description) }}</textarea>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="features_text" class="form-label">Features (one per line)</label>
        <textarea id="features_text" name="features_text" rows="5"
                  class="form-control @error('features_text') is-invalid @enderror"
                  placeholder="Unlimited gym access&#10;Locker facility&#10;Free fitness assessment">{{ old('features_text', $plan?->features ? implode("\n", $plan->features) : '') }}</textarea>
        @error('features_text')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1"
                   @checked(old('is_active', $plan?->is_active ?? true))>
            <label class="form-check-label" for="is_active">Active and available for assignment</label>
        </div>
    </div>
</div>
