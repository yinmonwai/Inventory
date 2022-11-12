<?php

namespace Database\Seeders;

use App\Models\ItemCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ItemCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // ItemCategory::create([
        //     'item_category_name' => 'Category 1',
        //     'created_user_id' => 1
        // ]);
        // ItemCategory::create([
        //     'item_category_name' => 'Category 2',
        //     'created_user_id' => 1
        // ]);
        // ItemCategory::create([
        //     'item_category_name' => 'Category 3',
        //     'created_user_id' => 1
        // ]);

        for ($i=1; $i <= 3; $i++) {
            for ($j=0; $j < 10; $j++) {
                ItemCategory::create([
                    'main_item_category_id' => $i,
                    'item_category_name' => ucwords(fake()->word),
                    'created_user_id' => 1
                ]);
            }
        }
    }
}
