<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Customer>
 */
class CustomerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'customer_name' => fake()->name,
            'phone' => fake()->phoneNumber,
            'email' => fake()->email,
            'address' => fake()->address,
            'credit_amt' => fake()->randomElement([ 0, 50000, 300000, 500000 , 50000000]),
            'credit_day' => fake()->randomElement([30, 15, 90]),
            // 'opening_credit_amt' => fake()->randomElement([ 0, 50000, 300000 ]),
            // 'current_credit_amt' => fake()->randomElement([0, 20000, 250000, 500000, 300000, 10000000]),
            'created_user_id' => 1
        ];
    }
}
