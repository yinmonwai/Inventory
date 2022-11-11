<?php

namespace Database\Seeders;

use App\Models\CashBank;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CashBankSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        CashBank::create([
            'cash_bank_type_id' => 1,
            'cash_bank_name' => 'Drawer',
            'created_user_id' => 1
        ]);

        CashBank::create([
            'cash_bank_type_id' => 1,
            'cash_bank_name' => 'Safe',
            'created_user_id' => 1
        ]);

        CashBank::create([
            'cash_bank_type_id' => 1,
            'cash_bank_name' => 'Owner',
            'created_user_id' => 1
        ]);

        $banks = ['CB Bank', 'UAB Bank', 'Kanbawza Bank', 'Ayeyarwady Bank', 'Yoma Bank', 'Myanmar Apex Bank'];
        foreach ($banks as $bank) {
            CashBank::create([
                'cash_bank_type_id' => 2,
                'cash_bank_name' => $bank,
                'created_user_id' => 1
            ]);
        }
    }
}
