@php($meal = $meal ?? null)

<div class="row g-3">
    <div class="col-md-5">
        <label for="meal_name-{{ $meal?->id ?? 'new' }}" class="form-label">Meal name</label>
        <input id="meal_name-{{ $meal?->id ?? 'new' }}" type="text" name="meal_name"
               value="{{ old('meal_name', $meal?->meal_name) }}"
               class="form-control @error('meal_name') is-invalid @enderror"
               placeholder="Breakfast, post-workout shake..." required>
        @error('meal_name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="meal_time-{{ $meal?->id ?? 'new' }}" class="form-label">Time</label>
        <input id="meal_time-{{ $meal?->id ?? 'new' }}" type="time" name="meal_time"
               value="{{ old('meal_time', $meal?->meal_time ? substr($meal->meal_time, 0, 5) : '') }}"
               class="form-control @error('meal_time') is-invalid @enderror">
        @error('meal_time')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="sort_order-{{ $meal?->id ?? 'new' }}" class="form-label">Display order</label>
        <input id="sort_order-{{ $meal?->id ?? 'new' }}" type="number" name="sort_order" min="0" max="255"
               value="{{ old('sort_order', $meal?->sort_order) }}"
               class="form-control @error('sort_order') is-invalid @enderror">
        @error('sort_order')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="description-{{ $meal?->id ?? 'new' }}" class="form-label">Foods / description</label>
        <textarea id="description-{{ $meal?->id ?? 'new' }}" name="description" rows="3"
                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $meal?->description) }}</textarea>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="calories-{{ $meal?->id ?? 'new' }}" class="form-label">Calories (kcal)</label>
        <input id="calories-{{ $meal?->id ?? 'new' }}" type="number" name="calories" min="0" max="20000"
               value="{{ old('calories', $meal?->calories) }}"
               class="form-control @error('calories') is-invalid @enderror">
        @error('calories')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="protein-{{ $meal?->id ?? 'new' }}" class="form-label">Protein (g)</label>
        <input id="protein-{{ $meal?->id ?? 'new' }}" type="number" name="protein" min="0" step="0.01"
               value="{{ old('protein', $meal?->protein) }}"
               class="form-control @error('protein') is-invalid @enderror">
        @error('protein')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="carbohydrate-{{ $meal?->id ?? 'new' }}" class="form-label">Carbs (g)</label>
        <input id="carbohydrate-{{ $meal?->id ?? 'new' }}" type="number" name="carbohydrate" min="0" step="0.01"
               value="{{ old('carbohydrate', $meal?->carbohydrate) }}"
               class="form-control @error('carbohydrate') is-invalid @enderror">
        @error('carbohydrate')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="fat-{{ $meal?->id ?? 'new' }}" class="form-label">Fat (g)</label>
        <input id="fat-{{ $meal?->id ?? 'new' }}" type="number" name="fat" min="0" step="0.01"
               value="{{ old('fat', $meal?->fat) }}"
               class="form-control @error('fat') is-invalid @enderror">
        @error('fat')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
