<?php
// FILE: app/Models/DailyReport.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailyReport extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'report_date' => 'date',
        'generated_at' => 'datetime',
        'per_account' => 'array',
        'total_sales' => 'decimal:2',
        'total_expenses' => 'decimal:2',
        'net' => 'decimal:2',
    ];
}