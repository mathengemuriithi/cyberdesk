<?php
// FILE: app/Http/Controllers/DailyReportController.php

namespace App\Http\Controllers;

use App\Models\DailyReport;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DailyReportController extends Controller
{
    public function index(Request $request)
    {
        $from = Carbon::yesterday()->toDateString();

        $query = DailyReport::query()
            ->whereDate('report_date', '>=', $from)
            ->orderByDesc('report_date');

        if ($request->filled('date')) {
            $query->whereDate('report_date', $request->input('date'));
        }

        $reports = $query->paginate(31)->withQueryString();

        return view('reports.index', [
            'reports' => $reports,
            'filterDate' => $request->input('date', ''),
            'fromDate' => $from,
        ]);
    }

    public function show(DailyReport $report)
    {
        $accounts = is_array($report->per_account) ? $report->per_account : [];
        return view('reports.show', compact('report', 'accounts'));
    }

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

    public function regenerate(DailyReport $report)
    {
        \Illuminate\Support\Facades\Artisan::call('reports:generate-daily', [
            '--date' => $report->report_date->toDateString(),
        ]);

        return redirect()
            ->route('reports.index')
            ->with('ok', 'Report regenerated for ' . $report->report_date->toDateString());
    }
}