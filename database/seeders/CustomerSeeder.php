<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // $data = file_get_contents(__DIR__ . "/customers.csv");
        // $data = explode("\n", trim($data));
        // array_shift($data);
        // foreach ($data as $line) {
        //     [$id, $name, $address] = explode(',', $line);

        //     Customer::create([
        //         'id' => $id,
        //         'customer_name' => $name,
        //         'address' => $address,
        //         'created_user_id' => 1,
        //     ]);
        // }

        Customer::create([
            'customer_name' => 'Default Customer',
            'created_user_id' => 1
        ]);
    }
}
