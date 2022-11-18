<?php

namespace Database\Seeders;

use App\Models\Store;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StoreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Store::create([
            'store_type_id' => 2,
            'store_id' => 1,
            'store_name' => 'ရွှေငါးမောင်မောင် (လှိုင်သာယာ) ပင်လယ်စာရောင်းဝယ်ရေး',
            'address' => '၆၀၁ (ခ)၊ ဘိုးရာဇာလမ်း၊ ၇ ရက်ကွက်၊ လှိုင်သာယာ',
            'is_visible' => true,
        ]);
    }
}
