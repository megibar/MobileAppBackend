<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MarketPriceSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['commodity' => 'Teff',  'market' => 'Addis Ababa', 'price' => 8500, 'unit' => 'quintal', 'status' => 'approved'],
            ['commodity' => 'Maize', 'market' => 'Addis Ababa', 'price' => 3600, 'unit' => 'quintal', 'status' => 'approved'],
            ['commodity' => 'Wheat', 'market' => 'Addis Ababa', 'price' => 4800, 'unit' => 'quintal', 'status' => 'approved'],
            ['commodity' => 'Teff',  'market' => 'Hawassa',     'price' => 8200, 'unit' => 'quintal', 'status' => 'approved'],
            ['commodity' => 'Maize', 'market' => 'Hawassa',     'price' => 3400, 'unit' => 'quintal', 'status' => 'approved'],
            ['commodity' => 'Wheat', 'market' => 'Hawassa',     'price' => 4600, 'unit' => 'quintal', 'status' => 'approved'],
            ['commodity' => 'Teff',  'market' => 'Bahir Dar',   'price' => 8000, 'unit' => 'quintal', 'status' => 'approved'],
            ['commodity' => 'Maize', 'market' => 'Bahir Dar',   'price' => 3500, 'unit' => 'quintal', 'status' => 'approved'],
            ['commodity' => 'Wheat', 'market' => 'Bahir Dar',   'price' => 4700, 'unit' => 'quintal', 'status' => 'approved'],
            ['commodity' => 'Teff',  'market' => 'Adama',       'price' => 8300, 'unit' => 'quintal', 'status' => 'approved'],
            ['commodity' => 'Maize', 'market' => 'Adama',       'price' => 3550, 'unit' => 'quintal', 'status' => 'approved'],
            ['commodity' => 'Wheat', 'market' => 'Adama',       'price' => 4750, 'unit' => 'quintal', 'status' => 'approved'],
        ];

        foreach ($rows as $row) {
            DB::table('market_prices')->updateOrInsert(
                ['commodity' => $row['commodity'], 'market' => $row['market']],
                array_merge($row, [
                    'updated_at' => now(),
                    'created_at' => now(),
                ])
            );
        }
    }
}
