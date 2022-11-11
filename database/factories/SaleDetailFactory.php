<?php

namespace Database\Factories;

use App\Models\Item;
use App\Models\Sale;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\SaleDetail>
 */
class SaleDetailFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'sale_id' => Sale::factory()->create(),
            'item_id' => Item::pluck('id')->random(),
            'price' => fake()->randomFloat(0, 2000, 20000),
            'qty' => fake()->randomDigitNotZero(),
        ];
    }
}
