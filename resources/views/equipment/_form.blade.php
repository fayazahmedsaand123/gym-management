@php($equipment = $equipment ?? null)

<div class="row g-3">
    <div class="col-md-6">
        <label for="name" class="form-label">Equipment name</label>
        <input id="name" type="text" name="name" value="{{ old('name', $equipment?->name) }}"
               class="form-control @error('name') is-invalid @enderror" required>
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="image_url" class="form-label">Equipment image URL</label>
        <input id="image_url" type="url" name="image_url" value="{{ old('image_url', $equipment?->image_url) }}"
               class="form-control @error('image_url') is-invalid @enderror"
               placeholder="https://images.unsplash.com/...">
        @error('image_url')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="category" class="form-label">Category</label>
        <input id="category" type="text" name="category" list="equipment-categories"
               value="{{ old('category', $equipment?->category) }}"
               class="form-control @error('category') is-invalid @enderror" required>
        <datalist id="equipment-categories">
            @foreach ($categories as $category)
                <option value="{{ $category }}"></option>
            @endforeach
        </datalist>
        @error('category')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="brand" class="form-label">Brand</label>
        <input id="brand" type="text" name="brand" value="{{ old('brand', $equipment?->brand) }}"
               class="form-control @error('brand') is-invalid @enderror">
        @error('brand')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-2">
        <label for="quantity" class="form-label">Quantity</label>
        <input id="quantity" type="number" name="quantity" min="1" max="10000"
               value="{{ old('quantity', $equipment?->quantity ?? 1) }}"
               class="form-control @error('quantity') is-invalid @enderror" required>
        @error('quantity')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="condition" class="form-label">Condition</label>
        <select id="condition" name="condition" class="form-select @error('condition') is-invalid @enderror" required>
            @foreach ($conditions as $value => $label)
                <option value="{{ $value }}" @selected(old('condition', $equipment?->condition ?? 'good') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('condition')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="status" class="form-label">Status</label>
        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
            @foreach ($statuses as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $equipment?->status ?? 'available') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="location" class="form-label">Location</label>
        <input id="location" type="text" name="location" value="{{ old('location', $equipment?->location) }}"
               class="form-control @error('location') is-invalid @enderror" placeholder="Main floor, studio 1...">
        @error('location')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="purchase_date" class="form-label">Purchase date</label>
        <input id="purchase_date" type="date" name="purchase_date"
               value="{{ old('purchase_date', $equipment?->purchase_date?->toDateString()) }}"
               class="form-control @error('purchase_date') is-invalid @enderror">
        @error('purchase_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="purchase_price" class="form-label">Purchase price ({{ config('gym.currency_symbol') }})</label>
        <input id="purchase_price" type="number" name="purchase_price" min="0" step="0.01"
               value="{{ old('purchase_price', $equipment?->purchase_price) }}"
               class="form-control @error('purchase_price') is-invalid @enderror">
        @error('purchase_price')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="last_maintenance_date" class="form-label">Last maintenance</label>
        <input id="last_maintenance_date" type="date" name="last_maintenance_date"
               value="{{ old('last_maintenance_date', $equipment?->last_maintenance_date?->toDateString()) }}"
               class="form-control @error('last_maintenance_date') is-invalid @enderror">
        @error('last_maintenance_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="next_maintenance_date" class="form-label">Next maintenance due</label>
        <input id="next_maintenance_date" type="date" name="next_maintenance_date"
               value="{{ old('next_maintenance_date', $equipment?->next_maintenance_date?->toDateString()) }}"
               class="form-control @error('next_maintenance_date') is-invalid @enderror">
        @error('next_maintenance_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="notes" class="form-label">Notes</label>
        <textarea id="notes" name="notes" rows="3"
                  class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $equipment?->notes) }}</textarea>
        @error('notes')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
