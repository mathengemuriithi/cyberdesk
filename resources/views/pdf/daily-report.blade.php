{{-- FILE: resources/views/pdf/daily-report.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $storeName }} — Daily Report {{ $date }}</title>
    <style>
        @page { margin: 26px 30px; }
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 10.5px; color: #1a1a1a; }
        h1 { font-size: 17px; margin: 0 0 2px 0; }
        h2 { font-size: 12.5px; margin: 16px 0 5px 0; border-bottom: 1px solid #cbd5e1; padding-bottom: 3px; }
        .sub { color: #555; margin: 0 0 12px 0; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 6px; }
        th, td { border: 1px solid #d1d5db; padding: 4px 6px; text-align: left; vertical-align: top; }
        th { background: #1f2937; color: #ffffff; font-weight: bold; font-size: 9.5px; }
        tfoot th { background: #e5e7eb; color: #111827; }
        tr:nth-child(even) td { background: #f9fafb; }
        .num { text-align: right; white-space: nowrap; }
        .empty { color: #6b7280; font-style: italic; }
        .footer { margin-top: 20px; font-size: 8.5px; color: #6b7280; text-align: center; }
        .summary { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        .summary td { padding: 6px 8px; border: 1px solid #d1d5db; }
        .summary td.label { background: #f3f4f6; font-weight: bold; }
        .neg { color: #b91c1c; }
        .pos { color: #047857; }
    </style>
</head>
<body>

    <h1>{{ $storeName }}: Daily Report {{ $date }}</h1>
    <p class="sub">Generated {{ now()->format('Y-m-d H:i') }} EAT</p>

    <table class="summary">
        <tr>
            <td class="label">Total sales</td>
            <td class="num">KES {{ number_format($report->total_sales, 2) }}</td>
            <td class="label">Total expenses</td>
            <td class="num">KES {{ number_format($report->total_expenses, 2) }}</td>
        </tr>
        <tr>
            <td class="label">Net profit</td>
            <td class="num {{ $report->net < 0 ? 'neg' : 'pos' }}">KES {{ number_format($report->net, 2) }}</td>
            <td class="label">Sales count</td>
            <td class="num">{{ $sales->count() }}</td>
        </tr>
        <tr>
            <td class="label">Expenses count</td>
            <td class="num">{{ $expenses->count() }}</td>
            <td class="label">Net position</td>
            <td class="num {{ $report->net < 0 ? 'neg' : 'pos' }}">{{ $report->net < 0 ? 'Loss' : 'Profit' }}</td>
        </tr>
    </table>

    <h2>Accounts</h2>
    <table>
        <thead>
            <tr>
                <th>Account</th>
                <th class="num">Opening</th>
                <th class="num">Sales</th>
                <th class="num">Expenses</th>
                <th class="num">Expected</th>
                <th class="num">Actual</th>
                <th class="num">Variance</th>
            </tr>
        </thead>
        <tbody>
            @forelse($accounts as $row)
                <tr>
                    <td>{{ $row['account'] }}</td>
                    <td class="num">{{ number_format($row['opening'], 2) }}</td>
                    <td class="num">{{ number_format($row['sales'], 2) }}</td>
                    <td class="num">{{ number_format($row['expenses'], 2) }}</td>
                    <td class="num">{{ number_format($row['expected'], 2) }}</td>
                    <td class="num">{{ number_format($row['actual'], 2) }}</td>
                    <td class="num {{ $row['variance'] < 0 ? 'neg' : ($row['variance'] > 0 ? 'pos' : '') }}">
                        {{ number_format($row['variance'], 2) }}
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="empty">No accounts</td></tr>
            @endforelse
        </tbody>
    </table>

    <h2>Sales by service</h2>
    <table>
        <thead>
            <tr>
                <th>Service</th>
                <th class="num">Qty</th>
                <th class="num">Amount (KES)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($salesByService as $row)
                <tr>
                    <td>{{ $row['service'] }}</td>
                    <td class="num">{{ $row['qty'] }}</td>
                    <td class="num">{{ number_format($row['amount'], 2) }}</td>
                </tr>
            @empty
                <tr><td colspan="3" class="empty">No sales</td></tr>
            @endforelse
        </tbody>
        @if(count($salesByService))
            <tfoot>
                <tr>
                    <th colspan="2" class="num">Total</th>
                    <th class="num">{{ number_format($report->total_sales, 2) }}</th>
                </tr>
            </tfoot>
        @endif
    </table>

    <h2>Sales details</h2>
    <table>
        <thead>
            <tr>
                <th>Time</th>
                <th>Service</th>
                <th class="num">Qty</th>
                <th class="num">Unit price</th>
                <th class="num">Amount</th>
                <th>Account</th>
                <th>Reference</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sales as $sale)
                <tr>
                    <td>{{ $sale->created_at?->format('H:i') ?? '' }}</td>
                    <td>{{ $sale->service_name }}</td>
                    <td class="num">{{ $sale->quantity }}</td>
                    <td class="num">{{ number_format($sale->unit_price, 2) }}</td>
                    <td class="num">{{ number_format($sale->amount, 2) }}</td>
                    <td>{{ $sale->account?->name ?? '' }}</td>
                    <td>{{ $sale->reference ?? '' }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="empty">No sales recorded</td></tr>
            @endforelse
        </tbody>
        @if($sales->count())
            <tfoot>
                <tr>
                    <th colspan="4" class="num">Total</th>
                    <th class="num">{{ number_format($sales->sum('amount'), 2) }}</th>
                    <th colspan="2"></th>
                </tr>
            </tfoot>
        @endif
    </table>

    <h2>Expenses by category</h2>
    <table>
        <thead>
            <tr>
                <th>Category</th>
                <th class="num">Amount (KES)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($expensesByCategory as $row)
                <tr>
                    <td>{{ $row['category'] }}</td>
                    <td class="num">{{ number_format($row['amount'], 2) }}</td>
                </tr>
            @empty
                <tr><td colspan="2" class="empty">No expenses</td></tr>
            @endforelse
        </tbody>
        @if(count($expensesByCategory))
            <tfoot>
                <tr>
                    <th class="num">Total</th>
                    <th class="num">{{ number_format($report->total_expenses, 2) }}</th>
                </tr>
            </tfoot>
        @endif
    </table>

    <h2>Expense details</h2>
    <table>
        <thead>
            <tr>
                <th>Time</th>
                <th>Category</th>
                <th>Details</th>
                <th>Description</th>
                <th>Account</th>
                <th class="num">Amount (KES)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($expenses as $expense)
                <tr>
                    <td>{{ $expense->created_at?->format('H:i') ?? '' }}</td>
                    <td>{{ ucfirst($expense->category) }}</td>
                    <td>{{ $expense->category_detail ?? '' }}</td>
                    <td>{{ $expense->description }}</td>
                    <td>{{ $expense->account?->name ?? '' }}</td>
                    <td class="num">{{ number_format($expense->amount, 2) }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="empty">No expenses recorded</td></tr>
            @endforelse
        </tbody>
        @if($expenses->count())
            <tfoot>
                <tr>
                    <th colspan="5" class="num">Total</th>
                    <th class="num">{{ number_format($expenses->sum('amount'), 2) }}</th>
                </tr>
            </tfoot>
        @endif
    </table>

    <p class="footer">Generated by {{ $storeName }} — CyberDesk</p>

</body>
</html>