@extends('layouts.app')

@section('title', 'Add Member')
@section('subtitle', 'Register a new member and optionally assign a membership plan.')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('members.index') }}">Members</a></li>
    <li class="breadcrumb-item active" aria-current="page">Add Member</li>
@endsection

@section('actions')
    <a href="{{ route('members.index') }}" class="btn btn-light btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
@endsection

@section('content')
    <form method="POST" action="{{ route('members.store') }}" enctype="multipart/form-data" novalidate>
        @csrf

        <div class="card mb-3">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-person"></i></span>
                    <div>
                        <h2 class="chart-title mb-0">Personal Information</h2>
                        <p class="chart-subtitle">Member profile and contact details.</p>
                    </div>
                </div>

                @include('members._form', ['member' => null])
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-card-checklist"></i></span>
                    <div>
                        <h2 class="chart-title mb-0">Initial Membership</h2>
                        <p class="chart-subtitle">Optional. Assign a plan and record the first payment.</p>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="membership_plan_id" class="form-label">Membership plan</label>
                        <select id="membership_plan_id" name="membership_plan_id"
                                class="form-select @error('membership_plan_id') is-invalid @enderror">
                            <option value="">No plan for now</option>
                            @foreach ($plans as $plan)
                                <option value="{{ $plan->id }}" data-price="{{ $plan->price }}"
                                        data-days="{{ $plan->duration_days }}"
                                        @selected((int) old('membership_plan_id') === $plan->id)>
                                    {{ $plan->name }} - {{ config('gym.currency_symbol') }}{{ number_format($plan->price, 0) }} / {{ $plan->duration_days }} days
                                </option>
                            @endforeach
                        </select>
                        @error('membership_plan_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-3">
                        <label for="membership_start_date" class="form-label">Start date</label>
                        <input id="membership_start_date" type="date" name="membership_start_date"
                               value="{{ old('membership_start_date', today()->format('Y-m-d')) }}"
                               class="form-control @error('membership_start_date') is-invalid @enderror">
                        @error('membership_start_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-3">
                        <label for="discount" class="form-label">Discount ({{ config('gym.currency_symbol') }})</label>
                        <input id="discount" type="number" name="discount" min="0" step="0.01"
                               value="{{ old('discount', 0) }}"
                               class="form-control @error('discount') is-invalid @enderror">
                        @error('discount')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="payment_method" class="form-label">Payment method</label>
                        <select id="payment_method" name="payment_method"
                                class="form-select @error('payment_method') is-invalid @enderror">
                            <option value="cash" @selected(old('payment_method', 'cash') === 'cash')>Cash</option>
                            <option value="bank_transfer" @selected(old('payment_method') === 'bank_transfer')>Bank transfer</option>
                            <option value="card" @selected(old('payment_method') === 'card')>Card</option>
                            <option value="jazzcash" @selected(old('payment_method') === 'jazzcash')>JazzCash</option>
                            <option value="easypaisa" @selected(old('payment_method') === 'easypaisa')>Easypaisa</option>
                        </select>
                        @error('payment_method')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="payment_status" class="form-label">Payment status</label>
                        <select id="payment_status" name="payment_status"
                                class="form-select @error('payment_status') is-invalid @enderror">
                            <option value="paid" @selected(old('payment_status', 'paid') === 'paid')>Paid</option>
                            <option value="pending" @selected(old('payment_status') === 'pending')>Pending</option>
                        </select>
                        @error('payment_status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="membership_notes" class="form-label">Membership notes</label>
                        <input id="membership_notes" type="text" name="membership_notes"
                               value="{{ old('membership_notes') }}"
                               class="form-control @error('membership_notes') is-invalid @enderror">
                        @error('membership_notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <div class="summary-box" id="membership-summary">
                            <div class="summary-row"><span>Plan price</span><strong id="summary-price">-</strong></div>
                            <div class="summary-row"><span>Tax ({{ config('gym.tax_percentage') }}%)</span><strong id="summary-tax">-</strong></div>
                            <div class="summary-row"><span>Discount</span><strong id="summary-discount">-</strong></div>
                            <div class="summary-row summary-total"><span>Total payable</span><strong id="summary-total">-</strong></div>
                            <div class="small text-muted mt-2" id="summary-end">Select a plan to preview the expiry date.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-accent">
                <i class="bi bi-check2 me-1"></i> Create Member
            </button>
            <a href="{{ route('members.index') }}" class="btn btn-light">Cancel</a>
        </div>
    </form>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const planSelect = document.getElementById('membership_plan_id');
            const startInput = document.getElementById('membership_start_date');
            const discountInput = document.getElementById('discount');
            const currency = @json(config('gym.currency_symbol'));
            const taxRate = Number(@json(config('gym.tax_percentage'))) || 0;

            if (!planSelect) return;

            const format = (value) => currency + Number(value).toLocaleString(undefined, {
                minimumFractionDigits: 0,
                maximumFractionDigits: 2,
            });

            const update = () => {
                const option = planSelect.options[planSelect.selectedIndex];
                const price = Number(option?.dataset.price || 0);
                const days = Number(option?.dataset.days || 0);
                const discount = Math.min(Number(discountInput.value || 0), price);
                const tax = price * (taxRate / 100);
                const total = Math.max(0, price - discount + tax);

                document.getElementById('summary-price').textContent = format(price);
                document.getElementById('summary-tax').textContent = format(tax);
                document.getElementById('summary-discount').textContent = format(discount);
                document.getElementById('summary-total').textContent = format(total);

                const endEl = document.getElementById('summary-end');
                if (!days || !startInput.value) {
                    endEl.textContent = 'Select a plan and start date to preview the expiry date.';
                    return;
                }

                const start = new Date(startInput.value + 'T00:00:00');
                start.setDate(start.getDate() + days - 1);

                endEl.textContent = 'Membership valid until ' + start.toLocaleDateString(undefined, {
                    day: '2-digit', month: 'short', year: 'numeric',
                });
            };

            [planSelect, startInput, discountInput].forEach((el) => {
                el.addEventListener('change', update);
                el.addEventListener('input', update);
            });

            update();
        });
    </script>
@endpush
