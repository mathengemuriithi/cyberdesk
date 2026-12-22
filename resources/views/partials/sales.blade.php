{{-- # FILE: resources/views/partials/sales.blade.php --}}
<table><tr><th>Time</th><th>Service</th><th>Qty</th><th>Amount</th><th>Account</th><th>Reference</th><th>By</th></tr>
@forelse ($sales as $s)
<tr><td>{{ $s->created_at?->format('H:i') }}</td><td>{{ $s->service_name }}</td><td>{{ $s->quantity }}</td><td>{{ number_format($s->amount, 2) }}</td><td>{{ $s->account->name }}</td><td>{{ $s->reference }}</td><td>{{ $s->recorder?->name }}</td></tr>
@empty <tr><td colspan="7">No sales.</td></tr>
@endforelse</table>
