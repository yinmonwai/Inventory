<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\ItemCategory;
use App\Models\ItemSub;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $data = file_get_contents(__DIR__ . "/items.csv");
        $data = explode("\n", trim($data));
        array_shift($data);
        foreach ($data as $line) {
            [$code, $name, $item_sub_id, $purchase_price, $sales_price] = explode(',', $line);
            if ($item_sub_id === 'NULL') continue;
            Item::create([
                'item_sub_id' => $item_sub_id,
                'item_code' => $code,
                'item_name' => $name,
                'unit' => '',
                'purchase_price' => 0,
                'sales_price' => (float) $sales_price,
                'reorder' => 0,
                'opening_qty' => 0,
                'current_qty' => 0,
                'created_user_id' => 1,
            ]);
        }


        // $categories = ItemCategory::whereHas('itemParentCategory')->pluck('id');
        // $subs = ItemSub::all('id');
        // $categories = ItemCategory::pluck('id');

        // for ($i=1; $i <= 500; $i++) {
        //     Item::create([
        //         'item_sub_id' => $subs->random()->id,
        //         'item_code' => fake()->ean8(),
        //         'item_name' => fake()->name,
        //         'unit' => fake()->randomElement(['Kg', 'Litre', 'Pound', 'Gram']),
        //         'purchase_price' => fake()->randomFloat(0, 2000, 20000),
        //         'sales_price' => fake()->randomFloat(0, 2000, 20000),
        //         'reorder' => 50,
        //         'opening_qty' => 0,
        //         'current_qty' => fake()->randomElement([40, 100, 50, 300, 500, 75, 30]),
        //         'created_user_id' => 1
        //     ]);
        // }

        // for ($i=1; $i <= 30; $i++) {
        //     Item::create([
        //         'item_category_id' => $i,
        //         'item_code' => fake()->ean8(),
        //         'item_name' => fake()->name,
        //         'unit' => fake()->randomElement(['Kg', 'Litre', 'Pound', 'Gram']),
        //         'purchase_price' => fake()->randomFloat(0, 2000, 20000),
        //         'sales_price' => fake()->randomFloat(0, 2000, 20000),
        //         'reorder' => 50,
        //         'opening_qty' => 0,
        //         'current_qty' => fake()->randomElement([40, 100, 50, 300, 500, 75, 30]),
        //         'created_user_id' => 1
        //     ]);
        // }

        // for ($i=1; $i <= 30; $i++) {
        //     Item::create([
        //         'item_category_id' => $i,
        //         'item_code' => fake()->ean8(),
        //         'item_name' => fake()->name,
        //         'unit' => fake()->randomElement(['Kg', 'Litre', 'Pound', 'Gram']),
        //         'purchase_price' => fake()->randomFloat(0, 2000, 20000),
        //         'sales_price' => fake()->randomFloat(0, 2000, 20000),
        //         'reorder' => 50,
        //         'opening_qty' => 0,
        //         'current_qty' => fake()->randomElement([40, 100, 50, 300, 500, 75, 30]),
        //         'created_user_id' => 1
        //     ]);
        // }

        // for ($i=1; $i <= 30; $i++) {
        //     Item::create([
        //         'item_category_id' => $i,
        //         'item_code' => fake()->ean8(),
        //         'item_name' => fake()->name,
        //         'unit' => fake()->randomElement(['Kg', 'Litre', 'Pound', 'Gram']),
        //         'purchase_price' => fake()->randomFloat(0, 2000, 20000),
        //         'sales_price' => fake()->randomFloat(0, 2000, 20000),
        //         'reorder' => 50,
        //         'opening_qty' => 0,
        //         'current_qty' => fake()->randomElement([40, 100, 50, 300, 500, 75, 30]),
        //         'created_user_id' => 1
        //     ]);
        // }
    }
}
