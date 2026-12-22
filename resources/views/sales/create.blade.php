{{-- # FILE: resources/views/sales/create.blade.php --}}
@extends('layouts.app')
@section('content')
<h1>New sale</h1>
<form class="card" method="post" action="{{ route('sales.store') }}">
    @csrf

    <label>Service (from catalog)
        <select class="in" name="service_id" id="service_id">
            <option value="">Other / custom service</option>
            @foreach ($services as $s)
                <option value="{{ $s->id }}"
                        data-name="{{ $s->name }}"
                        data-price="{{ $s->default_price }}">
                    {{ $s->name }} — KES {{ number_format($s->default_price, 2) }}
                </option>
            @endforeach
        </select>
    </label>

    <label>Specific service name
        <input class="in" type="text" name="service_name" id="service_name"
               value="{{ old('service_name') }}" required>
    </label>

    <label>Quantity
        <input class="in" type="number" min="1" name="quantity" id="qty" value="1" required>
    </label>

    <label>Unit price (KES)
        <input class="in" type="number" step="0.01" min="0" name="unit_price" id="price"
               value="{{ old('unit_price', 0) }}" required>
    </label>

    <p>Total: KES <strong id="total">0.00</strong></p>

    <label>Paid to
        <select class="in" name="payment_account_id" required>
            @foreach ($accounts as $a)
                <option value="{{ $a->id }}">{{ $a->name }}</option>
            @endforeach
        </select>
    </label>

    <label>Reference
        <input class="in" name="reference" placeholder="M-Pesa code (optional)">
    </label>

    <label>Date
        <input class="in" type="date" name="sale_date" value="{{ now()->toDateString() }}" required>
    </label>

    <button class="btn">Record sale</button>
</form>

<script>
    const el = id => document.getElementById(id);
    const serviceSelect = el('service_id');
    const serviceNameField = el('service_name');
    const priceField = el('price');
    const qtyField = el('qty');
    const totalEl = el('total');

    function recalc() {
        const q = parseFloat(qtyField.value) || 0;
        const p = parseFloat(priceField.value) || 0;
        totalEl.textContent = (q * p).toFixed(2);
    }

    serviceSelect.addEventListener('change', function () {
        const option = this.options[this.selectedIndex];
        if (this.value) {
            serviceNameField.value = option.dataset.name || '';
            priceField.value = option.dataset.price || 0;
        } else {
            serviceNameField.value = '';
            priceField.value = 0;
        }
        recalc();
    });

    qtyField.addEventListener('input', recalc);
    priceField.addEventListener('input', recalc);

    recalc();
</script>
@endsection