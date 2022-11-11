<?php

namespace Database\Seeders;

use App\Models\CashBankType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CashBankTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        CashBankType::create(['cash_bank_type_name' => 'Cash']);
        CashBankType::create(['cash_bank_type_name' => 'Bank']);
    }
}
