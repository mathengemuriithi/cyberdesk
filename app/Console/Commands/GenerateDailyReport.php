<?php
// FILE: app/Console/Commands/GenerateDailyReport.php

namespace App\Console\Commands;

use App\Models\CyberSale;
use App\Models\DailyReport;
use App\Models\Expense;
use App\Models\PaymentAccount;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class GenerateDailyReport extends Command
{
    protected $signature = 'reports:generate-daily {--date= : YYYY-MM-DD; defaults to today}';
    protected $description = 'Generate daily sales, expenses, and account reconciliation report';

    public function handle(): int
    {
        $dateInput = $this->option('date') ?: now()->toDateString();
        $date = Carbon::parse($dateInput)->toDateString();

        $sales = CyberSale::with('account')->whereDate('sale_date', $date)->get();
        $expenses = Expense::with('account')->whereDate('expense_date', $date)->get();
        $accounts = PaymentAccount::where('is_active', true)->orderBy('name')->get();

        $totalSales = (float) $sales->sum('amount');
        $totalExpenses = (float) $expenses->sum('amount');
        $net = $totalSales - $totalExpenses;

        $perAccount = [];
        foreach ($accounts as $account) {
            $accSales = (float) $sales->where('payment_account_id', $account->id)->sum('amount');
            $accExpenses = (float) $expenses->where('payment_account_id', $account->id)->sum('amount');
            $opening = (float) $account->opening_balance;
            $expected = $opening + $accSales - $accExpenses;
            $actual = (float) $account->current_balance;

            $perAccount[] = [
                'account_id' => $account->id,
                'account' => $account->name,
                'opening' => $opening,
                'sales' => $accSales,
                'expenses' => $accExpenses,
                'expected' => $expected,
                'actual' => $actual,
                'variance' => $actual - $expected,
            ];
        }

        $salesByService = $sales->groupBy('service_name')->map(function ($rows, $name) {
            return [
                'service' => $name,
                'qty' => (int) $rows->sum('quantity'),
                'amount' => (float) $rows->sum('amount'),
            ];
        })->values()->all();

        $expensesByCategory = $expenses->groupBy(function ($e) {
            return $e->category_detail
                ? $e->category . ' — ' . $e->category_detail
                : $e->category;
        })->map(function ($rows, $label) {
            return [
                'category' => $label,
                'amount' => (float) $rows->sum('amount'),
            ];
        })->values()->all();

        $report = DailyReport::whereDate('report_date', $date)->first();

        if ($report) {
            $report->fill([
                'total_sales' => $totalSales,
                'total_expenses' => $totalExpenses,
                'net' => $net,
                'per_account' => $perAccount,
                'generated_at' => now(),
            ])->save();
        } else {
            $report = DailyReport::create([
                'report_date' => $date,
                'total_sales' => $totalSales,
                'total_expenses' => $totalExpenses,
                'net' => $net,
                'per_account' => $perAccount,
                'generated_at' => now(),
            ]);
        }

        $storeName = Setting::current()->store_name ?? config('app.name');

        $pdf = Pdf::loadView('pdf.daily-report', [
            'report' => $report,
            'date' => $date,
            'sales' => $sales,
            'expenses' => $expenses,
            'accounts' => $perAccount,
            'salesByService' => $salesByService,
            'expensesByCategory' => $expensesByCategory,
            'storeName' => $storeName,
        ]);

        $pdfPath = 'reports/' . $date . '.pdf';
        Storage::disk('local')->put($pdfPath, $pdf->output());

        $report->pdf_path = $pdfPath;
        $report->save();

        $this->info("Report generated for {$date}. Sales: {$totalSales}, Expenses: {$totalExpenses}, Net: {$net}");

        return self::SUCCESS;
    }
}