<?php
// # FILE: app/Models/CyberService.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CyberService extends Model
{
    protected $guarded = ['id'];
    protected $casts = ['default_price' => 'decimal:2', 'is_active' => 'boolean'];
}
