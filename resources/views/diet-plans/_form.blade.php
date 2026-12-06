@php($dietPlan = $dietPlan ?? null)

<div class="row g-3">
    <div class="col-md-6">
        <label for="name" class="form-label">Plan name</label>
        <input id="name" type="text" name="name" value="{{ old('name', $dietPlan?->name) }}"
               class="form-control @error('name') is-invalid @enderror" required>
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="goal" class="form-label">Goal</label>
        <input id="goal" type="text" name="goal" value="{{ old('goal', $dietPlan?->goal) }}"
               class="form-control @error('goal') is-invalid @enderror"
               placeholder="Fat loss, muscle gain, maintenance...">
        @error('goal')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="member_id" class="form-label">Member</label>
        <select id="member_id" name="member_id" class="form-select @error('member_id') is-invalid @enderror" required>
            <option value="">Select a member</option>
            @foreach ($members as $member)
                <option value="{{ $member->id }}" @selected((int) old('member_id', $dietPlan?->member_id) === $member->id)>
                    {{ $member->full_name }} - {{ $member->member_code }} ({{ $member->phone }})
                </option>
            @endforeach
        </select>
        @error('member_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="trainer_id" class="form-label">Trainer / nutritionist</label>
        <select id="trainer_id" name="trainer_id" class="form-select @error('trainer_id') is-invalid @enderror">
            <option value="">No specific trainer</option>
            @foreach ($trainers as $trainer)
                <option value="{{ $trainer->id }}" @selected((int) old('trainer_id', $dietPlan?->trainer_id) === $trainer->id)>
                    {{ $trainer->full_name }} @if ($trainer->specialization) - {{ $trainer->specialization }} @endif
                </option>
            @endforeach
        </select>
        @error('trainer_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="start_date" class="form-label">Start date</label>
        <input id="start_date" type="date" name="start_date"
               value="{{ old('start_date', $dietPlan?->start_date?->toDateString() ?? today()->toDateString()) }}"
               class="form-control @error('start_date') is-invalid @enderror" required>
        @error('start_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="end_date" class="form-label">End date</label>
        <input id="end_date" type="date" name="end_date"
               value="{{ old('end_date', $dietPlan?->end_date?->toDateString()) }}"
               class="form-control @error('end_date') is-invalid @enderror">
        @error('end_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="meals_per_day" class="form-label">Meals per day</label>
        <input id="meals_per_day" type="number" name="meals_per_day" min="1" max="10"
               value="{{ old('meals_per_day', $dietPlan?->meals_per_day ?? 3) }}"
               class="form-control @error('meals_per_day') is-invalid @enderror" required>
        @error('meals_per_day')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="status" class="form-label">Status</label>
        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
            @foreach ($statuses as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $dietPlan?->status ?? 'active') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <hr class="my-1">
        <h3 class="chart-title mb-0">Daily nutrition targets</h3>
    </div>

    <div class="col-md-3">
        <label for="calories_target" class="form-label">Calories (kcal)</label>
        <input id="calories_target" type="number" name="calories_target" min="0" max="20000"
               value="{{ old('calories_target', $dietPlan?->calories_target) }}"
               class="form-control @error('calories_target') is-invalid @enderror">
        @error('calories_target')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="protein_target" class="form-label">Protein (g)</label>
        <input id="protein_target" type="number" name="protein_target" min="0" step="0.01"
               value="{{ old('protein_target', $dietPlan?->protein_target) }}"
               class="form-control @error('protein_target') is-invalid @enderror">
        @error('protein_target')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="carbohydrate_target" class="form-label">Carbohydrates (g)</label>
        <input id="carbohydrate_target" type="number" name="carbohydrate_target" min="0" step="0.01"
               value="{{ old('carbohydrate_target', $dietPlan?->carbohydrate_target) }}"
               class="form-control @error('carbohydrate_target') is-invalid @enderror">
        @error('carbohydrate_target')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="fat_target" class="form-label">Fat (g)</label>
        <input id="fat_target" type="number" name="fat_target" min="0" step="0.01"
               value="{{ old('fat_target', $dietPlan?->fat_target) }}"
               class="form-control @error('fat_target') is-invalid @enderror">
        @error('fat_target')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="notes" class="form-label">Notes / instructions</label>
        <textarea id="notes" name="notes" rows="3"
                  class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $dietPlan?->notes) }}</textarea>
        @error('notes')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
