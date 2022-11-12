<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\Customer;
use App\Models\Item;
use App\Models\Supplier;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        $this->call(StoreTypeSeeder::class);

        $this->call(StoreSeeder::class);

        $this->call(UserSeeder::class);

        $this->call(MainItemCategorySeeder::class);
        $this->call(ItemCategorySeeder::class);

        // Item::factory(50)->create();
        $this->call(ItemSeeder::class);

        Supplier::factory(20)->create();

        Customer::factory(20)->create();

        $this->call(CashBankTypeSeeder::class);

        $this->call(CashBankSeeder::class);

        $this->call(PaymentTypeSeeder::class);

        $this->call(ExpenseTypeSeeder::class);

        $this->call(StockoutTypeSeeder::class);
    }
}
