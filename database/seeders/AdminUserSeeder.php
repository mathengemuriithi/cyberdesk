<?php
// # FILE: database/seeders/AdminUserSeeder.php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(['email' => 'admin@cyberdesk.local'],
            ['name' => 'Admin', 'password' => Hash::make('changeme123')]);
    }
}
