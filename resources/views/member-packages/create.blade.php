@extends('layouts.app')

@section('title', 'Assign Training Package')
@section('subtitle', 'Sell a training package to '.$member->full_name.'.')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('members.index') }}">Members</a></li>
    <li class="breadcrumb-item"><a href="{{ route('members.show', $member) }}">{{ $member->full_name }}</a></li>
    <li class="breadcrumb-item active" aria-current="page">Assign Package</li>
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
                        <div class="detail-row"><span>Status</span>
                            <strong>
                                @if ($member->status === 'active')
                                    <span class="badge-soft badge-soft-success">Active</span>
                                @else
                                    <span class="badge-soft badge-soft-muted">{{ ucfirst($member->status) }}</span>
                                @endif
                            </strong>
                        </div>
                        <div class="detail-row"><span>Active packages</span><strong>{{ $member->trainingPackages()->active()->count() }}</strong></div>
                    </div>

                    @if ($member->currentMembership)
                        <hr>
                        <div class="small text-muted text-uppercase fw-semibold mb-2">Membership</div>
                        <div class="detail-list">
                            <div class="detail-row"><span>Plan</span><strong>{{ $member->currentMembership->plan?->name }}</strong></div>
                            <div class="detail-row"><span>Expires</span><strong>{{ $member->currentMembership->end_date->format('d M Y') }}</strong></div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-8">
            <div class="card">
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('member-packages.store', $member) }}" novalidate>
                        @csrf

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="training_package_id" class="form-label">Training package</label>
                                <select id="training_package_id" name="training_package_id"
                                        class="form-select @error('training_package_id') is-invalid @enderror" required>
                                    <option value="">Select a package</option>
                                    @foreach ($packages as $package)
                                        <option value="{{ $package->id }}"
                                                data-price="{{ $package->price }}"
                                                data-days="{{ $package->duration_days }}"
                                                data-sessions="{{ $package->sessions_count }}"
                                                data-trainer="{{ $package->trainer_id }}"
                                                @selected((int) old('training_package_id') === $package->id)>
                                            {{ $package->name }} - {{ config('gym.currency_symbol') }}{{ number_format($package->price, 0) }} / {{ $package->sessions_count }} sessions
                                        </option>
                                    @endforeach
                                </select>
                                @error('training_package_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="trainer_id" class="form-label">Trainer</label>
                                <select id="trainer_id" name="trainer_id"
                                        class="form-select @error('trainer_id') is-invalid @enderror">
                                    <option value="">Use package trainer</option>
                                    @foreach ($trainers as $trainer)
                                        <option value="{{ $trainer->id }}" @selected((int) old('trainer_id') === $trainer->id)>
                                            {{ $trainer->full_name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('trainer_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="start_date" class="form-label">Start date</label>
                                <input id="start_date" type="date" name="start_date"
                                       value="{{ old('start_date', today()->format('Y-m-d')) }}"
                                       class="form-control @error('start_date') is-invalid @enderror" required>
                                @error('start_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="total_sessions" class="form-label">Total sessions</label>
                                <input id="total_sessions" type="number" name="total_sessions" min="1" max="1000"
                                       value="{{ old('total_sessions') }}"
                                       class="form-control @error('total_sessions') is-invalid @enderror"
                                       placeholder="Package default">
                                @error('total_sessions')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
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
                                <div class="summary-box" id="package-summary">
                                    <div class="summary-row"><span>Package price</span><strong id="summary-price">-</strong></div>
                                    <div class="summary-row"><span>Tax ({{ config('gym.tax_percentage') }}%)</span><strong id="summary-tax">-</strong></div>
                                    <div class="summary-row"><span>Discount</span><strong id="summary-discount">-</strong></div>
                                    <div class="summary-row summary-total"><span>Total payable</span><strong id="summary-total">-</strong></div>
                                    <div class="small text-muted mt-2" id="summary-end">Select a package to preview the validity period.</div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 d-flex gap-2">
                            <button type="submit" class="btn btn-accent">
                                <i class="bi bi-check2 me-1"></i> Assign Package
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
            const packageSelect = document.getElementById('training_package_id');
            const trainerSelect = document.getElementById('trainer_id');
            const startInput = document.getElementById('start_date');
            const sessionsInput = document.getElementById('total_sessions');
            const discountInput = document.getElementById('discount');
            const currency = @json(config('gym.currency_symbol'));
            const taxRate = Number(@json(config('gym.tax_percentage'))) || 0;

            if (!packageSelect) return;

            const format = (value) => currency + Number(value).toLocaleString(undefined, {
                minimumFractionDigits: 0,
                maximumFractionDigits: 2,
            });

            const syncPackageDefaults = () => {
                const option = packageSelect.options[packageSelect.selectedIndex];

                if (option?.dataset.sessions && !sessionsInput.value) {
                    sessionsInput.value = option.dataset.sessions;
                }

                if (option?.dataset.trainer && trainerSelect && !trainerSelect.value) {
                    trainerSelect.value = option.dataset.trainer;
                }
            };

            const update = () => {
                const option = packageSelect.options[packageSelect.selectedIndex];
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
                    endEl.textContent = 'Select a package and start date to preview the validity period.';
                    return;
                }

                const start = new Date(startInput.value + 'T00:00:00');
                start.setDate(start.getDate() + days - 1);

                endEl.textContent = 'Package valid until ' + start.toLocaleDateString(undefined, {
                    day: '2-digit', month: 'short', year: 'numeric',
                });
            };

            packageSelect.addEventListener('change', () => {
                syncPackageDefaults();
                update();
            });
            [startInput, discountInput].forEach((el) => {
                el.addEventListener('change', update);
                el.addEventListener('input', update);
            });

            update();
        });
    </script>
@endpush
