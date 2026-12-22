<?php
// # FILE: database/seeders/PaymentAccountSeeder.php
namespace Database\Seeders;

use App\Models\PaymentAccount;
use Illuminate\Database\Seeder;

class PaymentAccountSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Cash' => 'cash', 'M-Pesa' => 'mpesa', 'Bank' => 'bank'] as $name => $type) {
            PaymentAccount::firstOrCreate(['name' => $name], ['type' => $type]);
        }
    }
}
