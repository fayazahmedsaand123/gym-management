@extends('layouts.app')

@section('title', 'Renew Membership')
@section('subtitle', 'Extend the membership for '.$member->full_name.'.')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('members.index') }}">Members</a></li>
    <li class="breadcrumb-item"><a href="{{ route('members.show', $member) }}">{{ $member->full_name }}</a></li>
    <li class="breadcrumb-item active" aria-current="page">Renew</li>
@endsection

@section('actions')
    <a href="{{ route('members.show', $member) }}" class="btn btn-light btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
@endsection

@section('content')
    <div class="row g-3">
        <div class="col-12 col-xl-4">
            <div class="card h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <span class="avatar-circle profile-avatar">
                            @if ($member->photo)
                                <img src="{{ asset('storage/'.$member->photo) }}" alt="{{ $member->full_name }}">
                            @else
                                {{ str($member->full_name)->substr(0, 1)->upper() }}
                            @endif
                        </span>
                        <div>
                            <div class="fw-semibold">{{ $member->full_name }}</div>
                            <div class="text-muted small">{{ $member->member_code }}</div>
                        </div>
                    </div>

                    <div class="detail-list">
                        <div class="detail-row"><span>Phone</span><strong>{{ $member->phone }}</strong></div>
                        <div class="detail-row"><span>Email</span><strong>{{ $member->email ?: '-' }}</strong></div>
                        <div class="detail-row"><span>Joining date</span><strong>{{ $member->joining_date?->format('d M Y') ?? '-' }}</strong></div>
                    </div>

                    <hr>

                    <div class="small text-muted text-uppercase fw-semibold mb-2">Current membership</div>
                    @if ($member->currentMembership)
                        <div class="detail-list">
                            <div class="detail-row"><span>Plan</span><strong>{{ $member->currentMembership->plan?->name }}</strong></div>
                            <div class="detail-row"><span>Valid until</span><strong>{{ $member->currentMembership->end_date->format('d M Y') }}</strong></div>
                            <div class="detail-row"><span>Status</span><span class="badge-soft badge-soft-success">Active</span></div>
                        </div>
                    @else
                        <p class="text-muted small mb-0">No active membership. A new membership will start on the selected date.</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-8">
            <div class="card">
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('members.renew.store', $member) }}" novalidate>
                        @csrf

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="membership_plan_id" class="form-label">Membership plan</label>
                                <select id="membership_plan_id" name="membership_plan_id"
                                        class="form-select @error('membership_plan_id') is-invalid @enderror" required>
                                    <option value="">Select a plan</option>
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
                                <label for="start_date" class="form-label">Start date</label>
                                <input id="start_date" type="date" name="start_date"
                                       value="{{ old('start_date', $defaultStart->format('Y-m-d')) }}"
                                       class="form-control @error('start_date') is-invalid @enderror" required>
                                @error('start_date')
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
                                        class="form-select @error('payment_method') is-invalid @enderror" required>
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
                                        class="form-select @error('payment_status') is-invalid @enderror" required>
                                    <option value="paid" @selected(old('payment_status', 'paid') === 'paid')>Paid</option>
                                    <option value="pending" @selected(old('payment_status') === 'pending')>Pending</option>
                                </select>
                                @error('payment_status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="notes" class="form-label">Notes</label>
                                <input id="notes" type="text" name="notes" value="{{ old('notes') }}"
                                       class="form-control @error('notes') is-invalid @enderror">
                                @error('notes')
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

                        <div class="mt-4 d-flex gap-2">
                            <button type="submit" class="btn btn-accent">
                                <i class="bi bi-arrow-repeat me-1"></i> Renew Membership
                            </button>
                            <a href="{{ route('members.show', $member) }}" class="btn btn-light">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const planSelect = document.getElementById('membership_plan_id');
            const startInput = document.getElementById('start_date');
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
