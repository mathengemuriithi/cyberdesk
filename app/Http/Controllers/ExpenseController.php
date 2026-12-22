<?php
// FILE: app/Http/Controllers/ExpenseController.php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\PaymentAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->input('date', now()->toDateString());

        return view('expenses.index', [
            'date' => $date,
            'expenses' => Expense::with('account')
                ->whereDate('expense_date', $date)
                ->latest('id')
                ->get(),
            'accounts' => PaymentAccount::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('expenses.create', [
            'accounts' => PaymentAccount::where('is_active', true)->orderBy('name')->get(),
            'date' => now()->toDateString(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category' => 'required|in:rent,electricity,internet,supplies,maintenance,salary,transport,other',
            'category_detail' => 'nullable|string|max:100',
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01|max:99999999',
            'payment_account_id' => 'required|exists:payment_accounts,id',
            'expense_date' => 'required|date_format:Y-m-d|before_or_equal:today',
        ]);

        $data['recorded_by'] = Auth::id();

        Expense::create($data);

        $this->refreshReports($data['expense_date']);

        return back()->with('ok', 'Expense recorded.');
    }

    protected function refreshReports(string $date): void
    {
        try {
            Artisan::call('reports:generate-daily', ['--date' => $date]);
        } catch (\Throwable $e) {
            report($e);
        }
    }
}