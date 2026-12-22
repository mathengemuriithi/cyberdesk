{{-- # FILE: resources/views/reports/index.blade.php --}}
@extends('layouts.app')
@section('content')
<h1>Daily reports</h1><div class="card"><table><tr><th>Date</th><th>Sales</th><th>Expenses</th><th>Net</th><th></th></tr>
@forelse ($reports as $r)
<tr><td><a href="{{ route('reports.show', $r) }}">{{ substr($r->report_date, 0, 10) }}</a></td><td>{{ $r->total_sales }}</td><td>{{ $r->total_expenses }}</td><td>{{ $r->net }}</td><td><a class="btn" href="{{ route('reports.download', $r) }}">PDF</a></td></tr>
@empty <tr><td colspan="5">No reports yet.</td></tr>
@endforelse</table>{{ $reports->links('pagination::simple-default') }}</div>
@endsection
