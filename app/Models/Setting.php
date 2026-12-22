<?php
// # FILE: app/Models/Setting.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $guarded = ['id'];

    public static function current(): self
    {
        return static::first() ?? static::create()->refresh();
    }
}
