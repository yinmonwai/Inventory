<?php

namespace Database\Seeders;

use App\Models\ItemMain;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ItemMainSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        ItemMain::create([
            'item_main_name' => 'ရွှေငါးမောင်မောင်',
            'item_main_code' => 1,
            'created_user_id' => 1,
        ]);

        ItemMain::create([
            'item_main_name' => 'China',
            'item_main_code' => 1,
            'created_user_id' => 1
        ]);

        ItemMain::create([
            'item_main_name' => 'New2',
            'item_main_code' => 208,
            'created_user_id' => 1
        ]);
    }
}
