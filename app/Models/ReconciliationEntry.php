<?php
// # FILE: app/Models/ReconciliationEntry.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReconciliationEntry extends Model
{
    protected $guarded = ['id'];
    protected $casts = ['entered_at' => 'datetime', 'expected_closing' => 'decimal:2',
        'actual_closing' => 'decimal:2', 'variance' => 'decimal:2'];
}
