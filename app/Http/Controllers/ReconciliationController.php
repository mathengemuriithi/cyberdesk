<?php
// # FILE: app/Http/Controllers/ReconciliationController.php
namespace App\Http\Controllers;

use App\Models\{CyberSale, CyberService, DailyReport, Expense, PaymentAccount, ReconciliationEntry};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Artisan, Auth};

class ReconciliationController extends Controller
{
    public function index(Request $r)
    {
        $data = $r->validate(['date' => 'nullable|date_format:Y-m-d|before_or_equal:today']);
        $date = $data['date'] ?? now()->toDateString();
        return view('reconciliation.index', ['date' => $date, 'rows' => $this->rows($date)]);
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'date' => 'required|date_format:Y-m-d|before_or_equal:today',
            'actual' => 'required|array',
            'actual.*' => 'nullable|numeric|max:9999999999',
        ]);
        $date = $data['date'];
        foreach ($this->rows($date) as $row) {
            $actual = $data['actual'][$row['id']] ?? null;
            if ($actual === null) continue;
            ReconciliationEntry::create([
                'date' => $date, 'payment_account_id' => $row['id'],
                'expected_closing' => $row['expected'], 'actual_closing' => $actual,
                'variance' => round($actual - $row['expected'], 2),
                'entered_by' => Auth::id(), 'entered_at' => now(),
            ]);
        }
        Artisan::call('reports:generate-daily', ['--date' => $date]);
        $this->refreshReports($date);
        return redirect()->route('reconciliation.index', ['date' => $date])->with('ok', 'Saved and report updated.');
    }

    private function rows(string $date): array
    {
        $previous = DailyReport::whereDate('report_date', '<', $date)->orderByDesc('report_date')->first();

        return PaymentAccount::orderBy('id')->get()->map(function ($a) use ($date, $previous) {
            $prev = collect($previous?->per_account)->firstWhere('name', $a->name);
            $opening = $prev
                ? $prev['actual_closing_used'] + $a->net('<', $date, substr($previous->report_date, 0, 10))
                : (float) $a->opening_balance + $a->net('<', $date);
            $in = (float) CyberSale::where('payment_account_id', $a->id)->whereDate('sale_date', $date)->sum('amount');
            $out = (float) Expense::where('payment_account_id', $a->id)->whereDate('expense_date', $date)->sum('amount');
            $entry = ReconciliationEntry::where('payment_account_id', $a->id)->whereDate('date', $date)->latest('id')->first();
            $expected = round($opening + $in - $out, 2);

            return ['id' => $a->id, 'name' => $a->name, 'opening' => $opening, 'sales' => $in, 'expenses' => $out,
                'expected' => $expected, 'actual' => $entry?->actual_closing,
                'variance' => $entry ? round($entry->actual_closing - $expected, 2) : null];
        })->all();
    }
}
