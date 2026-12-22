{{-- # FILE: resources/views/pdf/daily-report.blade.php --}}
@php $m = fn ($v) => $v === null ? 'Not entered' : number_format((float) $v, 2); @endphp
<!DOCTYPE html>
<html><head><meta charset="utf-8">
<style>
body{font-family:DejaVu Sans,sans-serif;font-size:11px;color:#111}
table{width:100%;border-collapse:collapse;margin-bottom:16px}
th,td{border:1px solid #bbb;padding:5px;text-align:right}
th:first-child,td:first-child{text-align:left}
th{background:#eee}
</style></head><body>
<h2>{{ $setting->store_name }}: Daily Report {{ $date }}</h2>
<p>Total sales: {{ $setting->currency }} {{ $m($report->total_sales) }}<br>
Total expenses: {{ $setting->currency }} {{ $m($report->total_expenses) }}<br>
<strong>Net profit: {{ $setting->currency }} {{ $m($report->net) }}</strong></p>

<h3>Accounts</h3>
<table><tr><th>Account</th><th>Opening</th><th>Sales</th><th>Expenses</th><th>Expected</th><th>Actual</th><th>Variance</th></tr>
@foreach ($report->per_account as $a)
<tr><td>{{ $a['name'] }}</td><td>{{ $m($a['opening']) }}</td><td>{{ $m($a['sales']) }}</td><td>{{ $m($a['expenses']) }}</td><td>{{ $m($a['expected_closing']) }}</td><td>{{ $m($a['actual_closing']) }}</td><td>{{ $a['variance'] === null ? '-' : $m($a['variance']) }}</td></tr>
@endforeach
</table>

<h3>Sales by service</h3>
<table><tr><th>Service</th><th>Qty</th><th>Amount</th></tr>
@forelse ($byService as $name => $items)
<tr><td>{{ $name }}</td><td>{{ $items->sum('quantity') }}</td><td>{{ $m($items->sum('amount')) }}</td></tr>
@empty
<tr><td colspan="3">No sales</td></tr>
@endforelse
</table>

<h3>Expenses by category</h3>
<table><tr><th>Category</th><th>Amount</th></tr>
@forelse ($byCategory as $category => $items)
<tr><td>{{ ucfirst($category) }}</td><td>{{ $m($items->sum('amount')) }}</td></tr>
@empty
<tr><td colspan="2">No expenses</td></tr>
@endforelse
</table>
<p>Generated {{ $report->generated_at->format('Y-m-d H:i') }} EAT</p>
</body></html>
