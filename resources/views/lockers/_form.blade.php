@php($locker = $locker ?? null)

<div class="row g-3">
    <div class="col-md-4">
        <label for="locker_number" class="form-label">Locker number</label>
        <input id="locker_number" type="text" name="locker_number" value="{{ old('locker_number', $locker?->locker_number) }}"
               class="form-control @error('locker_number') is-invalid @enderror" required>
        @error('locker_number')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="location" class="form-label">Location</label>
        <input id="location" type="text" name="location" list="locker-locations"
               value="{{ old('location', $locker?->location) }}"
               class="form-control @error('location') is-invalid @enderror" placeholder="Changing room A">
        <datalist id="locker-locations">
            @foreach ($locations as $locationOption)
                <option value="{{ $locationOption }}"></option>
            @endforeach
        </datalist>
        @error('location')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="price" class="form-label">Monthly price ({{ config('gym.currency_symbol') }})</label>
        <input id="price" type="number" name="price" min="0" step="0.01"
               value="{{ old('price', $locker?->price) }}"
               class="form-control @error('price') is-invalid @enderror">
        @error('price')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="status" class="form-label">Status</label>
        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
            @foreach ($statuses as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $locker?->status ?? 'available') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="notes" class="form-label">Notes</label>
        <textarea id="notes" name="notes" rows="3"
                  class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $locker?->notes) }}</textarea>
        @error('notes')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
