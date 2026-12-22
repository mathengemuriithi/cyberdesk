{{-- # FILE: resources/views/sales/index.blade.php --}}
@extends('layouts.app')
@section('content')
<h1>Sales</h1><p><a class="btn" href="{{ route('sales.create') }}">New sale</a></p>
<form><input class="in" type="date" name="date" value="{{ $date }}" onchange="this.form.submit()"></form>
<div class="card">@include('partials.sales')<p><strong>Total: KES {{ number_format($sales->sum('amount'), 2) }}</strong></p></div>
@endsection
