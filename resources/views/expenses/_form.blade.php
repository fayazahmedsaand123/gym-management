@php($expense = $expense ?? null)

<div class="row g-3">
    <div class="col-md-6">
        <label for="expense_category_id" class="form-label">Category</label>
        <select id="expense_category_id" name="expense_category_id"
                class="form-select @error('expense_category_id') is-invalid @enderror" required>
            <option value="">Select a category</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((int) old('expense_category_id', $expense?->expense_category_id) === $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('expense_category_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        @if ($categories->isEmpty())
            <div class="small text-danger mt-1">No expense categories available. Create one from the expenses page.</div>
        @endif
    </div>

    <div class="col-md-6">
        <label for="title" class="form-label">Title</label>
        <input id="title" type="text" name="title" value="{{ old('title', $expense?->title) }}"
               class="form-control @error('title') is-invalid @enderror"
               placeholder="e.g. Electricity bill, equipment repair" required>
        @error('title')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="amount" class="form-label">Amount ({{ config('gym.currency_symbol') }})</label>
        <input id="amount" type="number" name="amount" min="0.01" step="0.01"
               value="{{ old('amount', $expense?->amount) }}"
               class="form-control @error('amount') is-invalid @enderror" required>
        @error('amount')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="payment_method" class="form-label">Payment method</label>
        <select id="payment_method" name="payment_method"
                class="form-select @error('payment_method') is-invalid @enderror" required>
            @foreach ($methods as $value => $label)
                <option value="{{ $value }}" @selected(old('payment_method', $expense?->payment_method ?? 'cash') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('payment_method')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="expense_date" class="form-label">Expense date</label>
        <input id="expense_date" type="date" name="expense_date"
               value="{{ old('expense_date', $expense?->expense_date?->toDateString() ?? today()->toDateString()) }}"
               class="form-control @error('expense_date') is-invalid @enderror" required>
        @error('expense_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="description" class="form-label">Description</label>
        <textarea id="description" name="description" rows="3"
                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $expense?->description) }}</textarea>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-8">
        <label for="attachment" class="form-label">Attachment</label>
        <input id="attachment" type="file" name="attachment"
               class="form-control @error('attachment') is-invalid @enderror"
               accept=".jpg,.jpeg,.png,.webp,.pdf">
        @error('attachment')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <div class="form-text">JPG, PNG, WEBP or PDF up to 4 MB.</div>
    </div>

    @if ($expense?->attachment)
        <div class="col-md-4 d-flex align-items-end">
            <a href="{{ asset('storage/'.$expense->attachment) }}" target="_blank" class="btn btn-light w-100">
                <i class="bi bi-paperclip me-1"></i> Current attachment
            </a>
        </div>
    @endif
</div>
