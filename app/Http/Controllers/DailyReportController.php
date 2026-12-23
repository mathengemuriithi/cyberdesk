<?php
// # FILE: app/Http/Controllers/DailyReportController.php
namespace App\Http\Controllers;

use App\Models\{CyberSale, CyberService, DailyReport, Expense, PaymentAccount, ReconciliationEntry};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Artisan, Auth};

class DailyReportController extends Controller
{
    public function index() { return view('reports.index', ['reports' => DailyReport::orderByDesc('report_date')->paginate(31)]); }
    public function show(DailyReport $report) { return view('reports.show', compact('report')); }

public function download(DailyReport $report)
{
    $candidates = [
        storage_path('app/private/' . $report->pdf_path),
        storage_path('app/' . $report->pdf_path),
    ];

    foreach ($candidates as $path) {
        if ($report->pdf_path && is_file($path)) {
            return response()->download($path);
        }
    }

    abort(404, 'Report PDF not found. Regenerate the report.');
}
}