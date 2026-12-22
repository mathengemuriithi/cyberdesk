<?php
// # FILE: database/seeders/CyberServiceSeeder.php
namespace Database\Seeders;

use App\Models\CyberService;
use Illuminate\Database\Seeder;

class CyberServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            ['Printing A4 black and white', 10, 'page', 'print'],
            ['Printing A4 colour', 30, 'page', 'print'],
            ['Printing A3 black and white', 20, 'page', 'print'],
            ['Printing A3 colour', 60, 'page', 'print'],
            ['Photocopy A4 black and white', 5, 'copy', 'print'],
            ['Scanning A4 black and white', 10, 'page', 'scan'],
            ['Scanning A4 colour', 30, 'page', 'scan'],
            ['Typing', 50, 'page', 'type'],
            ['CV formatting', 200, 'job', 'type'],
            ['Binding', 80, 'job', 'other'],
            ['Lamination A4', 50, 'page', 'other'],
            ['Internet browsing', 50, 'hour', 'internet'],
            ['Phone charging', 30, 'job', 'other'],
            ['Passport photo', 100, 'job', 'other'],
            ['Email printing', 10, 'page', 'print'],
            ['KRA returns assistance', 500, 'job', 'other'],
            ['NTSA/eCitizen assistance', 300, 'job', 'other'],
        ];
        foreach ($services as [$name, $price, $unit, $category]) {
            // firstOrCreate: re-seeding never overwrites your edited prices.
            CyberService::firstOrCreate(['name' => $name],
                ['default_price' => $price, 'unit' => $unit, 'category' => $category]);
        }
    }
}
