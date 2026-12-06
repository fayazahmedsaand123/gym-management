@php($record = $record ?? null)

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label" for="equipment_id-{{ $record?->id ?? 'new' }}">Equipment</label>
        <select id="equipment_id-{{ $record?->id ?? 'new' }}" name="equipment_id"
                class="form-select @error('equipment_id') is-invalid @enderror" required>
            <option value="">Select equipment</option>
            @foreach ($equipmentOptions as $option)
                <option value="{{ $option->id }}" @selected((int) old('equipment_id', $record?->equipment_id ?? request('equipment_id')) === $option->id)>
                    {{ $option->name }} ({{ $option->equipment_code }})
                </option>
            @endforeach
        </select>
        @error('equipment_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label class="form-label" for="maintenance_date-{{ $record?->id ?? 'new' }}">Date</label>
        <input id="maintenance_date-{{ $record?->id ?? 'new' }}" type="date" name="maintenance_date"
               value="{{ old('maintenance_date', $record?->maintenance_date?->toDateString() ?? today()->toDateString()) }}"
               class="form-control @error('maintenance_date') is-invalid @enderror" required>
        @error('maintenance_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label class="form-label" for="type-{{ $record?->id ?? 'new' }}">Type</label>
        <select id="type-{{ $record?->id ?? 'new' }}" name="type"
                class="form-select @error('type') is-invalid @enderror" required>
            @foreach (\App\Models\EquipmentMaintenance::TYPES as $value => $label)
                <option value="{{ $value }}" @selected(old('type', $record?->type ?? 'routine') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('type')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label class="form-label" for="cost-{{ $record?->id ?? 'new' }}">Cost ({{ config('gym.currency_symbol') }})</label>
        <input id="cost-{{ $record?->id ?? 'new' }}" type="number" name="cost" min="0" step="0.01"
               value="{{ old('cost', $record?->cost) }}"
               class="form-control @error('cost') is-invalid @enderror">
        @error('cost')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-5">
        <label class="form-label" for="vendor-{{ $record?->id ?? 'new' }}">Vendor / technician</label>
        <input id="vendor-{{ $record?->id ?? 'new' }}" type="text" name="vendor"
               value="{{ old('vendor', $record?->vendor) }}"
               class="form-control @error('vendor') is-invalid @enderror">
        @error('vendor')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label" for="next_due_date-{{ $record?->id ?? 'new' }}">Next due date</label>
        <input id="next_due_date-{{ $record?->id ?? 'new' }}" type="date" name="next_due_date"
               value="{{ old('next_due_date', $record?->next_due_date?->toDateString()) }}"
               class="form-control @error('next_due_date') is-invalid @enderror">
        @error('next_due_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label class="form-label" for="description-{{ $record?->id ?? 'new' }}">Work performed / notes</label>
        <textarea id="description-{{ $record?->id ?? 'new' }}" name="description" rows="3"
                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $record?->description) }}</textarea>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
