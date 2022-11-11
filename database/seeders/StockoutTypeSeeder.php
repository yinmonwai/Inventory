<?php

namespace Database\Seeders;

use App\Models\StockoutType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StockoutTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        StockoutType::create([
            'stockout_type_name' => 'Donation',
        ]);
        StockoutType::create([
            'stockout_type_name' => 'Present',
        ]);
        StockoutType::create([
            'stockout_type_name' => 'Damage',
        ]);
        StockoutType::create([
            'stockout_type_name' => 'Waste',
        ]);
        StockoutType::create([
            'stockout_type_name' => 'Lost',
        ]);
    }
}
