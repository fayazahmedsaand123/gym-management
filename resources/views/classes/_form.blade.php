@php($gymClass = $gymClass ?? null)

<div class="row g-3">
    <div class="col-md-6">
        <label for="name" class="form-label">Class name</label>
        <input id="name" type="text" name="name" value="{{ old('name', $gymClass?->name) }}"
               class="form-control @error('name') is-invalid @enderror" required>
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="image_url" class="form-label">Class image URL</label>
        <input id="image_url" type="url" name="image_url" value="{{ old('image_url', $gymClass?->image_url) }}"
               class="form-control @error('image_url') is-invalid @enderror"
               placeholder="https://images.unsplash.com/...">
        @error('image_url')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="class_type" class="form-label">Class type</label>
        <input id="class_type" type="text" name="class_type" list="class-types"
               value="{{ old('class_type', $gymClass?->class_type) }}"
               class="form-control @error('class_type') is-invalid @enderror"
               placeholder="e.g. Yoga, HIIT, Strength" required>
        <datalist id="class-types">
            @foreach ($types as $classType)
                <option value="{{ $classType }}"></option>
            @endforeach
            <option value="Yoga"></option>
            <option value="HIIT"></option>
            <option value="Strength"></option>
            <option value="Cardio"></option>
            <option value="Zumba"></option>
            <option value="CrossFit"></option>
        </datalist>
        @error('class_type')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="trainer_id" class="form-label">Trainer</label>
        <select id="trainer_id" name="trainer_id" class="form-select @error('trainer_id') is-invalid @enderror">
            <option value="">No trainer assigned</option>
            @foreach ($trainers as $trainer)
                <option value="{{ $trainer->id }}" @selected((int) old('trainer_id', $gymClass?->trainer_id) === $trainer->id)>
                    {{ $trainer->full_name }} @if ($trainer->specialization) - {{ $trainer->specialization }} @endif
                </option>
            @endforeach
        </select>
        @error('trainer_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="room" class="form-label">Room</label>
        <input id="room" type="text" name="room" value="{{ old('room', $gymClass?->room) }}"
               class="form-control @error('room') is-invalid @enderror">
        @error('room')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="capacity" class="form-label">Capacity</label>
        <input id="capacity" type="number" name="capacity" min="1" max="1000"
               value="{{ old('capacity', $gymClass?->capacity ?? 20) }}"
               class="form-control @error('capacity') is-invalid @enderror" required>
        @error('capacity')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="duration_minutes" class="form-label">Duration (minutes)</label>
        <input id="duration_minutes" type="number" name="duration_minutes" min="5" max="600"
               value="{{ old('duration_minutes', $gymClass?->duration_minutes ?? 60) }}"
               class="form-control @error('duration_minutes') is-invalid @enderror" required>
        @error('duration_minutes')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="price" class="form-label">Drop-in price ({{ config('gym.currency_symbol') }})</label>
        <input id="price" type="number" name="price" min="0" step="0.01"
               value="{{ old('price', $gymClass?->price ?? 0) }}"
               class="form-control @error('price') is-invalid @enderror">
        @error('price')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3 d-flex align-items-end">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1"
                   @checked(old('is_active', $gymClass?->is_active ?? true))>
            <label class="form-check-label" for="is_active">Active and bookable</label>
        </div>
    </div>

    <div class="col-12">
        <label for="description" class="form-label">Description</label>
        <textarea id="description" name="description" rows="4"
                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $gymClass?->description) }}</textarea>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
