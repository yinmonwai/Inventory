<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Supplier>
 */
class SupplierFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'supplier_name' => fake()->company,
            'phone' => fake()->phoneNumber,
            'email' => fake()->email,
            'address' => fake()->address,
            'credit_amt' => fake()->randomFloat(0, 50000, 300000),
            'credit_day' => fake()->randomElement([30, 15, 90]),
            'opening_credit_amt' => fake()->randomFloat(0, 50000, 300000),
            'current_credit_amt' => fake()->randomFloat(0, 50000, 300000),
            'created_user_id' => 1
        ];
    }
}
