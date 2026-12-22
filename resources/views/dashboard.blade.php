{{-- # FILE: resources/views/dashboard.blade.php --}}
@extends('layouts.app')
@section('content')
<h1>Dashboard</h1>
<p><a class="btn" href="{{ route('sales.create') }}">New sale</a> <a class="btn" href="{{ route('expenses.index') }}">New expense</a> <a class="btn" href="{{ route('reconciliation.index') }}">Reconcile</a></p>
<div class="cards">
@foreach (["Today's Sales" => $sales, "Today's Expenses" => $expenses, "Today's Net" => $sales - $expenses] as $label => $v)
<div class="card">{{ $label }}<h1>KES {{ number_format($v, 2) }}</h1></div>
@endforeach
@foreach ($accounts as $a)
<div class="card">{{ $a->name }} Balance<h1>KES {{ number_format($a->current_balance, 2) }}</h1></div>
@endforeach
</div>
<div class="card"><canvas id="chart" height="100"></canvas></div>
<div class="card"><h1>Recent sales</h1>@include('partials.sales', ['sales' => $recentSales])</div>
<div class="card"><h1>Recent expenses</h1>@include('partials.expenses', ['expenses' => $recentExpenses])</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
if (window.Chart) new Chart(document.getElementById('chart'), {type: 'line', data: {labels: @json($labels), datasets: [
  {label: 'Sales', data: @json($salesData), borderColor: '#16a34a'},
  {label: 'Expenses', data: @json($expenseData), borderColor: '#dc2626'}]}});
</script>
@endsection
