<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MarketPriceSeeder extends Seeder
{
    public function run(): void
    {
        $today = now()->toDateString();

        $rows = [
            ['product' => 'Teff',  'market' => 'Addis Ababa', 'price' => 8500.00, 'unit' => 'Quintal', 'quantity' => 100.00, 'date' => $today, 'status' => 'Approved', 'image_asset' => 'assets/images/teff.jpg'],
            ['product' => 'Maize', 'market' => 'Addis Ababa', 'price' => 3600.00, 'unit' => 'Quintal', 'quantity' => 100.00, 'date' => $today, 'status' => 'Approved', 'image_asset' => 'assets/images/teff.jpg'],
            ['product' => 'Wheat', 'market' => 'Addis Ababa', 'price' => 4800.00, 'unit' => 'Quintal', 'quantity' => 100.00, 'date' => $today, 'status' => 'Approved', 'image_asset' => 'assets/images/teff.jpg'],
            ['product' => 'Teff',  'market' => 'Hawassa',     'price' => 8200.00, 'unit' => 'Quintal', 'quantity' => 100.00, 'date' => $today, 'status' => 'Approved', 'image_asset' => 'assets/images/teff.jpg'],
            ['product' => 'Maize', 'market' => 'Hawassa',     'price' => 3400.00, 'unit' => 'Quintal', 'quantity' => 100.00, 'date' => $today, 'status' => 'Approved', 'image_asset' => 'assets/images/teff.jpg'],
            ['product' => 'Wheat', 'market' => 'Hawassa',     'price' => 4600.00, 'unit' => 'Quintal', 'quantity' => 100.00, 'date' => $today, 'status' => 'Approved', 'image_asset' => 'assets/images/teff.jpg'],
            ['product' => 'Teff',  'market' => 'Bahir Dar',   'price' => 8000.00, 'unit' => 'Quintal', 'quantity' => 100.00, 'date' => $today, 'status' => 'Approved', 'image_asset' => 'assets/images/teff.jpg'],
            ['product' => 'Maize', 'market' => 'Bahir Dar',   'price' => 3500.00, 'unit' => 'Quintal', 'quantity' => 100.00, 'date' => $today, 'status' => 'Approved', 'image_asset' => 'assets/images/teff.jpg'],
            ['product' => 'Wheat', 'market' => 'Bahir Dar',   'price' => 4700.00, 'unit' => 'Quintal', 'quantity' => 100.00, 'date' => $today, 'status' => 'Approved', 'image_asset' => 'assets/images/teff.jpg'],
            ['product' => 'Teff',  'market' => 'Adama',       'price' => 8300.00, 'unit' => 'Quintal', 'quantity' => 100.00, 'date' => $today, 'status' => 'Approved', 'image_asset' => 'assets/images/teff.jpg'],
            ['product' => 'Maize', 'market' => 'Adama',       'price' => 3550.00, 'unit' => 'Quintal', 'quantity' => 100.00, 'date' => $today, 'status' => 'Approved', 'image_asset' => 'assets/images/teff.jpg'],
            ['product' => 'Wheat', 'market' => 'Adama',       'price' => 4750.00, 'unit' => 'Quintal', 'quantity' => 100.00, 'date' => $today, 'status' => 'Approved', 'image_asset' => 'assets/images/teff.jpg'],
        ];

        foreach ($rows as $row) {
            DB::table('market_prices')->updateOrInsert(
                ['product' => $row['product'], 'market' => $row['market'], 'date' => $row['date']],
                array_merge($row, [
                    'user_id' => null,
                    'updated_at' => now(),
                    'created_at' => now(),
                ])
            );
        }
    }
}


