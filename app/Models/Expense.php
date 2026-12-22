<?php
// # FILE: app/Models/Expense.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    const UPDATED_AT = null;
    protected $guarded = ['id'];
    protected $casts = ['amount' => 'decimal:2'];

    protected static function booted(): void
    {
        static::created(fn (self $e) => $e->account()->decrement('current_balance', $e->amount));
    }

    public function account() { return $this->belongsTo(PaymentAccount::class, 'payment_account_id'); }
    public function recorder() { return $this->belongsTo(User::class, 'recorded_by'); }
}
