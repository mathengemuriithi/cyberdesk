<?php
// # FILE: app/Models/PaymentAccount.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentAccount extends Model
{
    protected $guarded = ['id'];
    protected $casts = ['opening_balance' => 'decimal:2', 'current_balance' => 'decimal:2', 'is_active' => 'boolean'];

    /** Sales minus expenses, filtered by date, e.g. net('<', '2026-12-22'). */
    public function net(string $op, string $date, ?string $after = null): float
    {
        $sum = fn (string $model, string $col) => (float) $model::where('payment_account_id', $this->id)
            ->whereDate($col, $op, $date)
            ->when($after, fn ($q) => $q->whereDate($col, '>', $after))
            ->sum('amount');

        return $sum(CyberSale::class, 'sale_date') - $sum(Expense::class, 'expense_date');
    }
}
