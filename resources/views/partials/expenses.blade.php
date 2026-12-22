{{-- # FILE: resources/views/partials/expenses.blade.php --}}
<table><tr><th>Category</th><th>Description</th><th>Amount</th><th>Account</th></tr>
@forelse ($expenses as $e)
<tr><td>{{ ucfirst($e->category) }}</td><td>{{ $e->description }}</td><td>{{ number_format($e->amount, 2) }}</td><td>{{ $e->account->name }}</td></tr>
@empty <tr><td colspan="4">No expenses.</td></tr>
@endforelse</table>
