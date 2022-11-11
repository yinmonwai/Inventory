<?php

namespace Database\Seeders;

use App\Models\StoreType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StoreTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        StoreType::create([
            'store_type_name' => 'Store'
        ]);
        StoreType::create([
            'store_type_name' => 'Sales Center'
        ]);
    }
}
