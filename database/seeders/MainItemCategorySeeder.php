<?php

namespace Database\Seeders;

use App\Models\MainItemCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MainItemCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        MainItemCategory::create([
            'main_item_category_name' => 'Main Category 1',
            'created_user_id' => 1
        ]);

        MainItemCategory::create([
            'main_item_category_name' => 'Main Category 2',
            'created_user_id' => 1
        ]);

        MainItemCategory::create([
            'main_item_category_name' => 'Main Category 3',
            'created_user_id' => 1
        ]);
    }
}
