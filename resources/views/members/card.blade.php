<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Member Card - {{ $member->full_name }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="member-card-body">
    <div class="member-card-page">
        <div class="d-flex justify-content-between align-items-center mb-3 no-print">
            <a href="{{ route('members.show', $member) }}" class="btn btn-light btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Back to Profile
            </a>
            <button type="button" class="btn btn-accent btn-sm" onclick="window.print()">
                <i class="bi bi-printer me-1"></i> Print Card
            </button>
        </div>

        <div class="member-card">
            <div class="member-card-header">
                <div class="d-flex align-items-center gap-2">
                    <span class="brand-mark"><i class="bi bi-lightning-charge-fill"></i></span>
                    <div>
                        <div class="member-card-brand">{{ config('gym.name', config('app.name')) }}</div>
                        <div class="member-card-tagline">Member Identification Card</div>
                    </div>
                </div>
                <i class="bi bi-person-badge member-card-watermark"></i>
            </div>

            <div class="member-card-content">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <span class="member-card-photo">
                        @if ($member->photo)
                            <img src="{{ asset('storage/'.$member->photo) }}" alt="{{ $member->full_name }}">
                        @else
                            {{ str($member->full_name)->substr(0, 1)->upper() }}
                        @endif
                    </span>
                    <div>
                        <div class="member-card-name">{{ $member->full_name }}</div>
                        <div class="member-card-code">{{ $member->member_code }}</div>
                        <span class="badge-soft {{ $member->status === 'active' ? 'badge-soft-success' : 'badge-soft-muted' }} mt-1">
                            {{ ucfirst($member->status) }}
                        </span>
                    </div>
                </div>

                <div class="member-card-grid">
                    <div>
                        <span class="member-card-label">Plan</span>
                        <strong>{{ $member->currentMembership?->plan?->name ?? 'No active plan' }}</strong>
                    </div>
                    <div>
                        <span class="member-card-label">Valid Until</span>
                        <strong>{{ $member->currentMembership?->end_date?->format('d M Y') ?? '-' }}</strong>
                    </div>
                    <div>
                        <span class="member-card-label">Phone</span>
                        <strong>{{ $member->phone }}</strong>
                    </div>
                    <div>
                        <span class="member-card-label">Blood Group</span>
                        <strong>{{ $member->blood_group ?: '-' }}</strong>
                    </div>
                </div>

                <div class="member-card-barcode">
                    <svg id="member-barcode"></svg>
                </div>
            </div>
        </div>
    </div>

    <script>
        window.addEventListener('load', () => {
            if (window.JsBarcode) {
                window.JsBarcode('#member-barcode', @json($member->member_code), {
                    format: 'CODE128',
                    lineColor: '#15171c',
                    width: 2,
                    height: 54,
                    displayValue: true,
                    fontSize: 14,
                    margin: 0,
                });
            }
        });
    </script>
</body>
</html>
