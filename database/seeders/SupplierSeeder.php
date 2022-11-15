<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $data = file_get_contents(__DIR__ . "/suppliers.csv");
        $data = explode("\n", trim($data));
        array_shift($data);
        foreach ($data as $line) {
            [$id, $name, $address] = explode(',', $line);

            Supplier::create([
                'id' => $id,
                'supplier_name' => $name,
                'address' => $address,
                'created_user_id' => 1,
            ]);
        }
    }
}
