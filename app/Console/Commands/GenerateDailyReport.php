<?php
// # FILE: app/Console/Commands/GenerateDailyReport.php
namespace App\Console\Commands;

use App\Models\{CyberSale, DailyReport, Expense, PaymentAccount, ReconciliationEntry, Setting};
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\{DB, File, Log};

class GenerateDailyReport extends Command
{
    protected $signature = 'reports:generate-daily {--date= : YYYY-MM-DD, defaults to today}';
    protected $description = 'Build the daily report and PDF';

    public function handle(): int
    {
        try {
            $date = $this->option('date') ?: now()->toDateString();
            if (Carbon::createFromFormat('Y-m-d', $date)->toDateString() !== $date) {
                throw new \InvalidArgumentException('Date must be YYYY-MM-DD');
            }
            DB::transaction(fn () => $this->build($date));
            Log::info("Daily report generated for $date");
            $this->info("Report generated for $date");
            return self::SUCCESS;
        } catch (\Throwable $e) {
            Log::error('Daily report failed: '.$e->getMessage());
            $this->error($e->getMessage());
            return self::FAILURE;
        }
    }

    private function build(string $date): void
    {
        $sales = CyberSale::whereDate('sale_date', $date)->get();
        $expenses = Expense::whereDate('expense_date', $date)->get();
        $previous = DailyReport::whereDate('report_date', '<', $date)->orderByDesc('report_date')->first();
        $prevDate = $previous ? substr($previous->report_date, 0, 10) : null;
        $rows = [];

        foreach (PaymentAccount::orderBy('id')->get() as $account) {
            $prevRow = collect($previous?->per_account)->firstWhere('name', $account->name);
            // Include any days between the last report and this one.
            $opening = $prevRow
                ? $prevRow['actual_closing_used'] + $account->net('<', $date, $prevDate)
                : (float) $account->opening_balance + $account->net('<', $date);
            $in = (float) $sales->where('payment_account_id', $account->id)->sum('amount');
            $out = (float) $expenses->where('payment_account_id', $account->id)->sum('amount');
            $expected = round($opening + $in - $out, 2);

            $entry = ReconciliationEntry::whereDate('date', $date)
                ->where('payment_account_id', $account->id)->latest('id')->first();
            $later = $account->net('>', $date);
            $actual = $entry ? (float) $entry->actual_closing : null;
            // No count entered: use the live balance as it stood at the end of this date.
            $used = $actual ?? round((float) $account->current_balance - $later, 2);

            if ($entry) {
                $account->update(['current_balance' => round($used + $later, 2)]);
                $entry->update(['expected_closing' => $expected, 'variance' => round($actual - $expected, 2)]);
            }

            $rows[] = [
                'name' => $account->name, 'opening' => round($opening, 2), 'sales' => $in, 'expenses' => $out,
                'expected_closing' => $expected, 'actual_closing' => $actual, 'actual_closing_used' => $used,
                'variance' => $actual === null ? null : round($actual - $expected, 2),
            ];
        }

        $report = DailyReport::whereDate('report_date', $date)->first() ?? new DailyReport(['report_date' => $date]);
        $report->fill([
            'total_sales' => $sales->sum('amount'),
            'total_expenses' => $expenses->sum('amount'),
            'net' => $sales->sum('amount') - $expenses->sum('amount'),
            'per_account' => $rows,
            'pdf_path' => "reports/$date.pdf",
            'generated_at' => now(),
        ])->save();

        File::ensureDirectoryExists(storage_path('app/reports'));
        Pdf::loadView('pdf.daily-report', [
            'report' => $report, 'date' => $date, 'setting' => Setting::current(),
            'byService' => $sales->groupBy('service_name'),
            'byCategory' => $expenses->groupBy('category'),
        ])->save(storage_path("app/reports/$date.pdf"));
    }
}
