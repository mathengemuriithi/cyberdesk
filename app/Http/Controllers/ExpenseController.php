<?php
// # FILE: app/Http/Controllers/ExpenseController.php
namespace App\Http\Controllers;

use App\Models\{CyberSale, CyberService, DailyReport, Expense, PaymentAccount, ReconciliationEntry};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Artisan, Auth};

class ExpenseController extends Controller
{
    public function index(Request $r)
    {
        $date = $r->input('date', now()->toDateString());
        return view('expenses.index', ['date' => $date,
            'expenses' => Expense::with('account')->whereDate('expense_date', $date)->latest('id')->get(),
            'accounts' => PaymentAccount::where('is_active', true)->get()]);
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'category' => 'required|in:rent,electricity,internet,supplies,maintenance,salary,transport,other',
            'description' => 'required|max:255',
            'amount' => 'required|numeric|min:0.01|max:99999999',
            'payment_account_id' => 'required|exists:payment_accounts,id',
            'expense_date' => 'required|date_format:Y-m-d|before_or_equal:today',
        ]);
        Expense::create($data + ['recorded_by' => Auth::id()]);
        $this->refreshReports($data['expense_date']);
        return back()->with('ok', 'Expense recorded.');
    }
}
