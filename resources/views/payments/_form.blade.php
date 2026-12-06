@php($payment = $payment ?? null)

<div class="row g-3">
    <div class="col-md-6">
        <label for="member_id" class="form-label">Member</label>
        <select id="member_id" name="member_id" class="form-select @error('member_id') is-invalid @enderror" required>
            <option value="">Select a member</option>
            @foreach ($members as $member)
                <option value="{{ $member->id }}" @selected((int) old('member_id', $payment?->member_id) === $member->id)>
                    {{ $member->full_name }} - {{ $member->member_code }} ({{ $member->phone }})
                </option>
            @endforeach
        </select>
        @error('member_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="payment_type" class="form-label">Payment type</label>
        <select id="payment_type" name="payment_type" class="form-select @error('payment_type') is-invalid @enderror" required>
            @foreach ($types as $value => $label)
                <option value="{{ $value }}" @selected(old('payment_type', $payment?->payment_type ?? 'membership') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('payment_type')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="payment_method" class="form-label">Payment method</label>
        <select id="payment_method" name="payment_method" class="form-select @error('payment_method') is-invalid @enderror" required>
            @foreach ($methods as $value => $label)
                <option value="{{ $value }}" @selected(old('payment_method', $payment?->payment_method ?? 'cash') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('payment_method')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="amount" class="form-label">Amount ({{ config('gym.currency_symbol') }})</label>
        <input id="amount" type="number" name="amount" min="0" step="0.01"
               value="{{ old('amount', $payment?->amount ?? 0) }}"
               class="form-control payment-total-input @error('amount') is-invalid @enderror" required>
        @error('amount')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="discount" class="form-label">Discount ({{ config('gym.currency_symbol') }})</label>
        <input id="discount" type="number" name="discount" min="0" step="0.01"
               value="{{ old('discount', $payment?->discount ?? 0) }}"
               class="form-control payment-total-input @error('discount') is-invalid @enderror">
        @error('discount')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="tax" class="form-label">Tax ({{ config('gym.currency_symbol') }})</label>
        <input id="tax" type="number" name="tax" min="0" step="0.01"
               value="{{ old('tax', $payment?->tax ?? 0) }}"
               class="form-control payment-total-input @error('tax') is-invalid @enderror">
        @error('tax')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="payment_date" class="form-label">Payment date</label>
        <input id="payment_date" type="date" name="payment_date"
               value="{{ old('payment_date', $payment?->payment_date?->toDateString() ?? today()->toDateString()) }}"
               class="form-control @error('payment_date') is-invalid @enderror" required>
        @error('payment_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="due_date" class="form-label">Due date</label>
        <input id="due_date" type="date" name="due_date"
               value="{{ old('due_date', $payment?->due_date?->toDateString()) }}"
               class="form-control @error('due_date') is-invalid @enderror">
        @error('due_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="status" class="form-label">Status</label>
        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
            @foreach ($statuses as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $payment?->status ?? 'paid') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="reference" class="form-label">Reference</label>
        <input id="reference" type="text" name="reference" value="{{ old('reference', $payment?->reference) }}"
               class="form-control @error('reference') is-invalid @enderror"
               placeholder="Transaction / receipt reference">
        @error('reference')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <div class="summary-box">
            <div class="summary-row"><span>Subtotal</span><strong id="total-preview-amount">0</strong></div>
            <div class="summary-row"><span>Discount</span><strong id="total-preview-discount">0</strong></div>
            <div class="summary-row"><span>Tax</span><strong id="total-preview-tax">0</strong></div>
            <div class="summary-row summary-total"><span>Total payable</span><strong id="total-preview-total">0</strong></div>
        </div>
    </div>

    <div class="col-12">
        <label for="notes" class="form-label">Notes</label>
        <textarea id="notes" name="notes" rows="3"
                  class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $payment?->notes) }}</textarea>
        @error('notes')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const symbol = @json(config('gym.currency_symbol'));
            const amount = document.getElementById('amount');
            const discount = document.getElementById('discount');
            const tax = document.getElementById('tax');
            const previewAmount = document.getElementById('total-preview-amount');
            const previewDiscount = document.getElementById('total-preview-discount');
            const previewTax = document.getElementById('total-preview-tax');
            const previewTotal = document.getElementById('total-preview-total');

            if (!amount || !discount || !tax) {
                return;
            }

            const format = function (value) {
                return symbol + Number(value || 0).toLocaleString(undefined, {
                    minimumFractionDigits: 0,
                    maximumFractionDigits: 2,
                });
            };

            const update = function () {
                const base = Number(amount.value || 0);
                const discountValue = Number(discount.value || 0);
                const taxValue = Number(tax.value || 0);
                const total = Math.max(0, base - discountValue + taxValue);

                previewAmount.textContent = format(base);
                previewDiscount.textContent = format(discountValue);
                previewTax.textContent = format(taxValue);
                previewTotal.textContent = format(total);
            };

            [amount, discount, tax].forEach(function (input) {
                input.addEventListener('input', update);
            });

            update();
        });
    </script>
@endpush
