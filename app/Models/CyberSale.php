<?php
// # FILE: app/Models/CyberSale.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CyberSale extends Model
{
    const UPDATED_AT = null;
    protected $guarded = ['id'];
    protected $casts = ['unit_price' => 'decimal:2', 'amount' => 'decimal:2', 'quantity' => 'integer'];

    protected static function booted(): void
    {
        // Keep the account balance live.
        static::created(fn (self $s) => $s->account()->increment('current_balance', $s->amount));
    }

    public function account() { return $this->belongsTo(PaymentAccount::class, 'payment_account_id'); }
    public function recorder() { return $this->belongsTo(User::class, 'recorded_by'); }
}
