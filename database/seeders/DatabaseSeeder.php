<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\Customer;
use App\Models\Item;
use App\Models\Store;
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

        // $this->call(StoreTypeSeeder::class);

        if ($this->command->confirm('Set store with default data?', true)) {
            $this->command->call('migrate:fresh');
            $this->call(StoreSeeder::class);
        } else {
            $this->command->call('migrate:fresh');
            $store_id = $this->command->ask('Enter Store Id:');
            $store_name = $this->command->ask('Name:');
            $phone = $this->command->ask('Phone:');
            $email = $this->command->ask('Email:');
            $address = $this->command->ask('Address:');
            $is_visible = $this->command->ask('Store Detail Visible?', true);

            Store::create([
                'store_id' => $store_id,
                'store_name' =>$store_name,
                'phone' => $phone,
                'email' => $email,
                'address' => $address,
                'is_visible' => $is_visible
            ]);
        }

        $this->call(UserSeeder::class);

        $this->call(ItemMainSeeder::class);
        $this->call(ItemSubSeeder::class);

        $this->call(ItemSeeder::class);

        // Supplier::factory(20)->create();
        $this->call(SupplierSeeder::class);

        // Customer::factory(20)->create();
        $this->call(CustomerSeeder::class);

        $this->call(CashBankTypeSeeder::class);

        $this->call(CashBankSeeder::class);

        $this->call(PaymentTypeSeeder::class);

        $this->call(ExpenseTypeSeeder::class);

        $this->call(StockoutTypeSeeder::class);
    }
}
