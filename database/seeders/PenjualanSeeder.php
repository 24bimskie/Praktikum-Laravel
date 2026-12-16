<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PenjualanSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('penjualan')->insert([
            [
                'name'        => 'Water Gun',
                'code'        => 'TOY#WG01',
                'category'    => 'Water Games',
                'price'       => 100,
                'stock_count' => 1000,
                'created_at'  => '2024-11-24 15:45:40',
                'updated_at'  => null,
            ],
            [
                'name'        => 'Word Puzzles',
                'code'        => 'TOY#PZ01',
                'category'    => 'Puzzles',
                'price'       => 200,
                'stock_count' => 200,
                'created_at'  => '2024-11-24 15:45:41',
                'updated_at'  => null,
            ],
            [
                'name'        => 'Basket Ball',
                'code'        => 'TOY#BB01',
                'category'    => 'Outdoor Toys',
                'price'       => 2000,
                'stock_count' => 500,
                'created_at'  => '2024-11-24 15:45:42',
                'updated_at'  => null,
            ],
        ]);
    }
}