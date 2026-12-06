<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $data['title'] }}</title>
    <style>
        @page { margin: 28px 30px; }
        * { box-sizing: border-box; }
        body { margin: 0; color: #172033; font-family: DejaVu Sans, sans-serif; font-size: 10px; }
        .report-header { border-bottom: 3px solid #7c3aed; padding-bottom: 14px; margin-bottom: 18px; }
        .report-brand { color: #7c3aed; font-size: 16px; font-weight: bold; letter-spacing: .4px; }
        .report-title { margin: 8px 0 3px; font-size: 24px; color: #111827; }
        .report-subtitle { margin: 0; color: #64748b; font-size: 11px; }
        .report-meta { margin-top: 10px; color: #475569; font-size: 10px; }
        .summary { width: 100%; border-collapse: separate; border-spacing: 8px; margin: 0 -8px 18px; }
        .summary td { width: 16.66%; padding: 11px 12px; background: #f5f3ff; border: 1px solid #ede9fe; border-radius: 8px; vertical-align: top; }
        .summary .label { color: #64748b; font-size: 9px; text-transform: uppercase; letter-spacing: .5px; }
        .summary .value { margin-top: 5px; color: #111827; font-size: 14px; font-weight: bold; }
        .section { margin-top: 20px; page-break-inside: avoid; }
        .section-title { margin: 0 0 8px; color: #111827; font-size: 13px; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th { background: #111827; color: #fff; text-align: left; padding: 7px 8px; font-size: 9px; text-transform: uppercase; letter-spacing: .35px; }
        table.data td { border-bottom: 1px solid #e5e7eb; padding: 7px 8px; color: #334155; }
        table.data tr:nth-child(even) td { background: #f8fafc; }
        table.data th:last-child, table.data td:last-child { text-align: right; }
        .muted { color: #64748b; text-align: center; padding: 14px; }
        .footer { position: fixed; bottom: -10px; left: 0; right: 0; border-top: 1px solid #e5e7eb; padding-top: 7px; color: #94a3b8; font-size: 8px; }
        .footer .right { float: right; }
    </style>
</head>
<body>
    <div class="footer">
        {{ config('gym.name') }} &middot; {{ $data['title'] }}
        <span class="right">Generated {{ now()->format('d M Y, h:i A') }}</span>
    </div>

    <div class="report-header">
        <div class="report-brand">{{ config('gym.name') }}</div>
        <h1 class="report-title">{{ $data['title'] }}</h1>
        <p class="report-subtitle">{{ $data['subtitle'] }}</p>
        <div class="report-meta">Period: {{ $period }}</div>
    </div>

    <table class="summary">
        <tr>
            @foreach ($data['summary'] as $item)
                <td>
                    <div class="label">{{ $item['label'] }}</div>
                    <div class="value">{{ $item['value'] }}</div>
                </td>
                @if ($loop->iteration % 6 === 0 && ! $loop->last)
                    </tr><tr>
                @endif
            @endforeach
        </tr>
    </table>

    @foreach ($data['tables'] as $table)
        <div class="section">
            <h2 class="section-title">{{ $table['title'] }}</h2>
            <table class="data">
                <thead>
                    <tr>
                        @foreach ($table['headings'] as $heading)
                            <th>{{ $heading }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @forelse ($table['rows'] as $row)
                        <tr>
                            @foreach ($row as $cell)
                                <td>{{ $cell }}</td>
                            @endforeach
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ count($table['headings']) }}" class="muted">No records found for this period.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endforeach
</body>
</html>
