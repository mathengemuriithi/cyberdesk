{{-- FILE: resources/views/expenses/index.blade.php --}}
@extends('layouts.app')
@section('content')

<h1>Expenses — {{ $date }}</h1>

@if(session('ok'))
    <div class="alert">{{ session('ok') }}</div>
@endif

<form class="card" method="get" action="{{ route('expenses.index') }}">
    <label>Date
        <input class="in" type="date" name="date" value="{{ $date }}">
    </label>
    <button class="btn">Filter</button>
</form>

<form class="card" method="post" action="{{ route('expenses.store') }}">
    @csrf

    <label>Category
        <select class="in" name="category" id="expense_category" required>
            <option value="rent" @selected(old('category') == 'rent')>Rent</option>
            <option value="electricity" @selected(old('category') == 'electricity')>Electricity</option>
            <option value="internet" @selected(old('category') == 'internet')>Internet / Tokens</option>
            <option value="supplies" @selected(old('category') == 'supplies')>Supplies / Stationery</option>
            <option value="maintenance" @selected(old('category') == 'maintenance')>Maintenance</option>
            <option value="salary" @selected(old('category') == 'salary')>Salary / Wages</option>
            <option value="transport" @selected(old('category') == 'transport')>Transport</option>
            <option value="other" @selected(old('category') == 'other')>Other</option>
        </select>
    </label>

    <label>Category details (optional)
        <input class="in" type="text" name="category_detail" id="category_detail"
               value="{{ old('category_detail') }}"
               placeholder="e.g. Toner cartridge, Airtime, Water bill">
    </label>

    <label>Description
        <input class="in" type="text" name="description" value="{{ old('description') }}" required>
    </label>

    <label>Amount (KES)
        <input class="in" type="number" step="0.01" min="0.01" name="amount"
               value="{{ old('amount') }}" required>
    </label>

    <label>Paid from
        <select class="in" name="payment_account_id" required>
            @foreach($accounts as $a)
                <option value="{{ $a->id }}" @selected(old('payment_account_id') == $a->id)>
                    {{ $a->name }}
                </option>
            @endforeach
        </select>
    </label>

    <label>Date
        <input class="in" type="date" name="expense_date"
               value="{{ old('expense_date', $date) }}" required>
    </label>

    <button class="btn">Record expense</button>
</form>

@if($expenses->isEmpty())
    <p>No expenses recorded for {{ $date }}.</p>
@else
    <table class="table">
        <thead>
            <tr>
                <th>Time</th>
                <th>Category</th>
                <th>Description</th>
                <th>Account</th>
                <th class="num">Amount (KES)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($expenses as $expense)
                <tr>
                    <td>{{ $expense->created_at?->format('H:i') ?? '' }}</td>
                    <td>
                        {{ ucfirst($expense->category) }}
                        @if($expense->category_detail)
                            — {{ $expense->category_detail }}
                        @endif
                    </td>
                    <td>{{ $expense->description }}</td>
                    <td>{{ $expense->account?->name ?? '—' }}</td>
                    <td class="num">{{ number_format($expense->amount, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="4" class="num">Total</th>
                <th class="num">{{ number_format($expenses->sum('amount'), 2) }}</th>
            </tr>
        </tfoot>
    </table>
@endif

<script>
    const cat = document.getElementById('expense_category');
    const detail = document.getElementById('category_detail');
    function toggleDetail() {
        if (!detail || !cat) return;
        detail.required = cat.value === 'other';
        detail.placeholder = cat.value === 'other'
            ? 'Required: specify the expense'
            : 'e.g. Toner cartridge, Airtime, Water bill';
    }
    if (cat && detail) {
        cat.addEventListener('change', toggleDetail);
        toggleDetail();
    }
</script>

@endsection