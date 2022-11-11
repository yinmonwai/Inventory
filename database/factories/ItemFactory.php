<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Item>
 */
class ItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'item_category_id' => fake()->randomElement([1,2,3]),
            'item_code' => fake()->ean8(),
            'item_name' => fake()->name,
            'unit' => fake()->randomElement(['Kg', 'Litre', 'Pound', 'Gram']),
            'purchase_price' => fake()->randomFloat(0, 2000, 20000),
            'sales_price' => fake()->randomFloat(0, 2000, 20000),
            'reorder' => 50,
            'opening_qty' => 0,
            'current_qty' => fake()->randomElement([40, 100, 50, 300, 500, 75, 30]),
            'created_user_id' => 1
        ];
    }
}
