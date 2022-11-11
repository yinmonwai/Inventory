<?php

namespace Database\Factories;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Sale>
 */
class SaleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'store_id' => 1,
            'sale_date' => fake()->date,
            'invoice_no' => fake()->ean8(),
            'customer_id' => Customer::pluck('id')->random(),
            'sub_total' => fake()->randomFloat(0, 2000, 200000),
            'sub_total' => fake()->randomFloat(0, 2000, 200000),
            'payment_date' => fake()->date,
            'payment_type_id' => 1,
            'cash_bank_id' => 1,
            'created_user_id' => 1,
        ];
    }
}
