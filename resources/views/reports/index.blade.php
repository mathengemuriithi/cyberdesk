{{-- FILE: resources/views/reports/index.blade.php --}}
@extends('layouts.app')
@section('content')

<h1>Daily Reports</h1>

@if(session('ok'))
    <div class="alert">{{ session('ok') }}</div>
@endif

<form class="card" method="get" action="{{ route('reports.index') }}">
    <label>Filter by date (optional)
        <input class="in" type="date" name="date" value="{{ $filterDate }}">
    </label>
    <button class="btn">Filter</button>
    <a class="btn" href="{{ route('reports.index') }}">Clear</a>
</form>

@if($reports->isEmpty())
    <p>No reports generated yet. Generate one with:</p>
    <pre>php artisan reports:generate-daily --date={{ now()->toDateString() }}</pre>
@else
    <table class="table">
        <thead>
            <tr>
                <th>Report date</th>
                <th class="num">Sales (KES)</th>
                <th class="num">Expenses (KES)</th>
                <th class="num">Net (KES)</th>
                <th>Generated at</th>
                <th>PDF</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reports as $report)
                <tr>
                    <td>{{ $report->report_date->toDateString() }}</td>
                    <td class="num">{{ number_format($report->total_sales, 2) }}</td>
                    <td class="num">{{ number_format($report->total_expenses, 2) }}</td>
                    <td class="num">{{ number_format($report->net, 2) }}</td>
                    <td>{{ $report->generated_at?->format('Y-m-d H:i') ?? '' }}</td>
                    <td>
                        @if($report->pdf_path)
                            <a href="{{ route('reports.download', $report) }}">Download</a>
                        @else
                            <span>Not generated</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('reports.show', $report) }}">View</a>
                        <form method="post" action="{{ route('reports.regenerate', $report) }}" style="display:inline">
                            @csrf
                            <button type="submit">Regenerate</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 12px;">
        {{ $reports->links() }}
    </div>
@endif

@endsection