<?php
// # FILE: app/Http/Controllers/DashboardController.php
namespace App\Http\Controllers;

use App\Models\{CyberSale, CyberService, DailyReport, Expense, PaymentAccount, ReconciliationEntry};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Artisan, Auth};

class DashboardController extends Controller
{
    public function __invoke()
    {
        $today = now()->toDateString();
        $days = collect(range(6, 0))->map(fn ($i) => now()->subDays($i)->toDateString());

        return view('dashboard', [
            'sales' => (float) CyberSale::whereDate('sale_date', $today)->sum('amount'),
            'expenses' => (float) Expense::whereDate('expense_date', $today)->sum('amount'),
            'accounts' => PaymentAccount::orderBy('id')->get(),
            'labels' => $days,
            'salesData' => $days->map(fn ($d) => (float) CyberSale::whereDate('sale_date', $d)->sum('amount')),
            'expenseData' => $days->map(fn ($d) => (float) Expense::whereDate('expense_date', $d)->sum('amount')),
            'recentSales' => CyberSale::with('account', 'recorder')->latest('id')->take(5)->get(),
            'recentExpenses' => Expense::with('account')->latest('id')->take(5)->get(),
        ]);
    }
}
