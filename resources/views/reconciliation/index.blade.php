{{-- # FILE: resources/views/reconciliation/index.blade.php --}}
@extends('layouts.app')
@section('content')
<h1>Reconciliation</h1>
<form><input class="in" type="date" name="date" value="{{ $date }}" onchange="this.form.submit()"></form>
<form method="post" action="{{ route('reconciliation.store') }}">@csrf
<input type="hidden" name="date" value="{{ $date }}">
<div class="cards">
@foreach ($rows as $row)
<div class="card"><h1>{{ $row['name'] }}</h1>
Opening: {{ number_format($row['opening'], 2) }}<br>Sales: {{ number_format($row['sales'], 2) }}<br>Expenses: {{ number_format($row['expenses'], 2) }}<br>
<strong>Expected: {{ number_format($row['expected'], 2) }}</strong>
<label><p>Actual closing</p><input class="in" type="number" step="0.01" name="actual[{{ $row['id'] }}]" value="{{ $row['actual'] }}"></label>
@if ($row['variance'] !== null)<strong style="color:{{ $row['variance'] < 0 ? '#dc2626' : '#16a34a' }}">Variance: {{ number_format($row['variance'], 2) }}</strong>@endif
</div>
@endforeach
</div><button class="btn">Save actuals</button></form>
@endsection
