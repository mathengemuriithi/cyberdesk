<?php
// # FILE: app/Http/Controllers/Controller.php
namespace App\Http\Controllers;

use App\Models\{CyberSale, CyberService, DailyReport, Expense, PaymentAccount, ReconciliationEntry};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Artisan, Auth};

abstract class Controller
{
    /** Regenerate existing reports from this date onwards, oldest first. */
    protected function refreshReports(string $date): void
    {
        foreach (DailyReport::whereDate('report_date', '>=', $date)->orderBy('report_date')->get() as $report) {
            Artisan::call('reports:generate-daily', ['--date' => substr($report->report_date, 0, 10)]);
        }
    }
}
