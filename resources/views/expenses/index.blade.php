{{-- # FILE: resources/views/expenses/index.blade.php --}}
@extends('layouts.app')
@section('content')
<h1>Expenses</h1>
<form class="card" method="post" action="{{ route('expenses.store') }}">@csrf
<label>Category<select class="in" name="category">
@foreach (['rent', 'electricity', 'internet', 'supplies', 'maintenance', 'salary', 'transport', 'other'] as $c)<option value="{{ $c }}">{{ ucfirst($c) }}</option>@endforeach
</select></label>
<label>Description<input class="in" name="description" required></label>
<label>Amount<input class="in" type="number" step="0.01" min="0.01" name="amount" required></label>
<label>Paid from<select class="in" name="payment_account_id">
@foreach ($accounts as $a)<option value="{{ $a->id }}">{{ $a->name }}</option>@endforeach
</select></label>
<label>Date<input class="in" type="date" name="expense_date" value="{{ now()->toDateString() }}" required></label>
<button class="btn">Add expense</button></form>
<form><input class="in" type="date" name="date" value="{{ $date }}" onchange="this.form.submit()"></form>
<div class="card">@include('partials.expenses')</div>
@endsection
