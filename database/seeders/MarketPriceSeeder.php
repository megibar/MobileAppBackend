<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MarketPriceSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['crop' => 'Teff',  'market' => 'Addis Ababa', 'unit' => 'kg', 'quantity' => 100, 'price' => 85, 'status' => 'approved'],
            ['crop' => 'Maize', 'market' => 'Addis Ababa', 'unit' => 'kg', 'quantity' => 100, 'price' => 36, 'status' => 'approved'],
            ['crop' => 'Wheat', 'market' => 'Addis Ababa', 'unit' => 'kg', 'quantity' => 100, 'price' => 48, 'status' => 'approved'],
            ['crop' => 'Teff',  'market' => 'Hawassa',     'unit' => 'kg', 'quantity' => 100, 'price' => 82, 'status' => 'approved'],
            ['crop' => 'Maize', 'market' => 'Hawassa',     'unit' => 'kg', 'quantity' => 100, 'price' => 34, 'status' => 'approved'],
            ['crop' => 'Wheat', 'market' => 'Hawassa',     'unit' => 'kg', 'quantity' => 100, 'price' => 46, 'status' => 'approved'],
            ['crop' => 'Teff',  'market' => 'Bahir Dar',   'unit' => 'kg', 'quantity' => 100, 'price' => 80, 'status' => 'approved'],
            ['crop' => 'Maize', 'market' => 'Bahir Dar',   'unit' => 'kg', 'quantity' => 100, 'price' => 35, 'status' => 'approved'],
            ['crop' => 'Wheat', 'market' => 'Bahir Dar',   'unit' => 'kg', 'quantity' => 100, 'price' => 47, 'status' => 'approved'],
            ['crop' => 'Teff',  'market' => 'Adama',       'unit' => 'kg', 'quantity' => 100, 'price' => 83, 'status' => 'approved'],
            ['crop' => 'Maize', 'market' => 'Adama',       'unit' => 'kg', 'quantity' => 100, 'price' => 35.5, 'status' => 'approved'],
            ['crop' => 'Wheat', 'market' => 'Adama',       'unit' => 'kg', 'quantity' => 100, 'price' => 47.5, 'status' => 'approved'],
        ];

        foreach ($rows as $row) {
            DB::table('market_prices')->updateOrInsert(
                ['crop' => $row['crop'], 'market' => $row['market']],
                array_merge($row, [
                    'updated_at' => now(),
                    'created_at' => now(),
                ])
            );
        }
    }
}

