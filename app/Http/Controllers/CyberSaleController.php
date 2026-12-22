<?php
// # FILE: app/Http/Controllers/CyberSaleController.php
namespace App\Http\Controllers;

use App\Models\{CyberSale, CyberService, DailyReport, Expense, PaymentAccount, ReconciliationEntry};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Artisan, Auth};

class CyberSaleController extends Controller
{
    public function index(Request $r)
    {
        $date = $r->input('date', now()->toDateString());
        return view('sales.index', ['date' => $date,
            'sales' => CyberSale::with('account', 'recorder')->whereDate('sale_date', $date)->latest('id')->get()]);
    }

    public function create()
    {
        return view('sales.create', [
            'services' => CyberService::where('is_active', true)->orderBy('name')->get(),
            'accounts' => PaymentAccount::where('is_active', true)->get(),
        ]);
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'service_id' => 'nullable|exists:cyber_services,id',
            'service_name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1|max:100000',
            'unit_price' => 'required|numeric|min:0|max:999999',
            'payment_account_id' => 'required|exists:payment_accounts,id',
            'reference' => 'nullable|max:255',
            'sale_date' => 'required|date_format:Y-m-d|before_or_equal:today',
        ]);
        CyberSale::create($data + [
            'service_name' => CyberService::findOrFail($data['service_id'])->name,
            'amount' => round($data['quantity'] * $data['unit_price'], 2),
            'recorded_by' => Auth::id(),
        ]);
        $this->refreshReports($data['sale_date']);
        return redirect()->route('sales.create')->with('ok', 'Sale recorded.');
    }
}
