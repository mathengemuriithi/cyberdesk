<?php
// # FILE: app/Models/DailyReport.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailyReport extends Model
{
    protected $guarded = ['id'];
    protected $casts = ['per_account' => 'array', 'generated_at' => 'datetime',
        'total_sales' => 'decimal:2', 'total_expenses' => 'decimal:2', 'net' => 'decimal:2'];
}
