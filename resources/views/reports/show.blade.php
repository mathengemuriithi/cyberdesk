{{-- # FILE: resources/views/reports/show.blade.php --}}
@extends('layouts.app')
@section('content')
<h1>Report {{ substr($report->report_date, 0, 10) }}</h1>
<div class="card">Sales {{ $report->total_sales }} | Expenses {{ $report->total_expenses }} | <strong>Net {{ $report->net }}</strong></div>
<div class="card"><table><tr><th>Account</th><th>Opening</th><th>Sales</th><th>Expenses</th><th>Expected</th><th>Actual</th><th>Variance</th></tr>
@foreach ($report->per_account as $a)
<tr>@foreach (['name', 'opening', 'sales', 'expenses', 'expected_closing', 'actual_closing', 'variance'] as $k)<td>{{ $a[$k] ?? '-' }}</td>@endforeach</tr>
@endforeach</table></div>
<a class="btn" href="{{ route('reports.download', $report) }}">Download PDF</a>
@endsection
