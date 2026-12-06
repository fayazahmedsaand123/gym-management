@php
    $exportQuery = [
        'report' => $report['key'],
        'from' => $from->toDateString(),
        'to' => $to->toDateString(),
    ];
@endphp

<a href="{{ route('reports.export', $exportQuery + ['format' => 'pdf']) }}" class="btn btn-light btn-sm">
    <i class="bi bi-file-earmark-pdf me-1"></i> PDF
</a>
<a href="{{ route('reports.export', $exportQuery + ['format' => 'xlsx']) }}" class="btn btn-light btn-sm">
    <i class="bi bi-file-earmark-excel me-1"></i> Excel
</a>
<a href="{{ route('reports.export', $exportQuery + ['format' => 'csv']) }}" class="btn btn-light btn-sm">
    <i class="bi bi-file-earmark-text me-1"></i> CSV
</a>
<button type="button" class="btn btn-dark-soft btn-sm no-print" onclick="window.print()">
    <i class="bi bi-printer me-1"></i> Print
</button>
