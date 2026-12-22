{{-- # FILE: resources/views/sales/create.blade.php --}}
@extends('layouts.app')
@section('content')
<h1>New sale</h1>
<form class="card" method="post" action="{{ route('sales.store') }}">@csrf
<label>Service<select class="in" name="service_id" id="service" required><option value="">Choose...</option>
@foreach ($services as $s)<option value="{{ $s->id }}" data-price="{{ $s->default_price }}">{{ $s->name }}</option>@endforeach
</select></label>
<label>Quantity<input class="in" type="number" min="1" name="quantity" id="qty" value="1" required></label>
<label>Unit price<input class="in" type="number" step="0.01" min="0" name="unit_price" id="price" required></label>
<p>Total: KES <strong id="total">0.00</strong></p>
<label>Paid to<select class="in" name="payment_account_id">
@foreach ($accounts as $a)<option value="{{ $a->id }}">{{ $a->name }}</option>@endforeach
</select></label>
<label>Reference<input class="in" name="reference" placeholder="M-Pesa code (optional)"></label>
<label>Date<input class="in" type="date" name="sale_date" value="{{ now()->toDateString() }}" required></label>
<button class="btn">Record sale</button></form>
<script>
const el = id => document.getElementById(id);
const total = () => el('total').textContent = (el('qty').value * el('price').value).toFixed(2);
el('service').onchange = e => { el('price').value = e.target.selectedOptions[0].dataset.price || ''; total(); };
el('qty').oninput = el('price').oninput = total;
</script>
@endsection
