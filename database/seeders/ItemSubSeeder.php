<?php

namespace Database\Seeders;

use App\Models\ItemSub;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ItemSubSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $item_subs = [
            [
                'name' => 'အိန်ဂျယ်မွန်း',
                'main_id' => 1,
                'sort_code' => '01'
            ],
            [
                'name' => 'အချဉ်စုံ',
                'main_id' => 1,
                'sort_code' => '02'
            ],
            [
                'name' => 'China',
                'main_id' => 1,
                'sort_code' => '03'
            ],
            [
                'name' => 'CP',
                'main_id' => 1,
                'sort_code' => '04'
            ],
            [
                'name' =>'ရွှေငါး',
                'main_id' => 1,
                'sort_code' => '05'
            ],
            [
                'name' =>'ဆာတေး',
                'main_id' => 1,
                'sort_code' => '06'
            ],
            [
                'name' =>'အပြင် ရွှေငါး',
                'main_id' => 1,
                'sort_code' => '07'
            ],
            [
                'name' =>'ဟိုရှီ',
                'main_id' => 1,
                'sort_code' => '08'
            ],
            [
                'name' =>'ကြူကြူမွှေး',
                'main_id' => 1,
                'sort_code' => '09'
            ],
            [
                'name' =>'ကောင်း/ရှယ်',
                'main_id' => 1,
                'sort_code' => '10'
            ],
            [
                'name' =>'Hone Shin',
                'main_id' => 1,
                'sort_code' => '11'
            ],
            [
                'name' =>'New Life',
                'main_id' => 1,
                'sort_code' => '12'
            ],
            [
                'name' =>'Miki',
                'main_id' => 1,
                'sort_code' => '13'
            ],
            [
                'name' =>'PFP',
                'main_id' => 1,
                'sort_code' => '14'
            ],
            [
                'name' =>'ဒုတ်',
                'main_id' => 1,
                'sort_code' => '15'
            ],
            [
                'name' =>'Smile',
                'main_id' => 1,
                'sort_code' => '16'
            ],
            [
                'name' =>'TVI',
                'main_id' => 1,
                'sort_code' => '17'
            ],
            [
                'name' =>'WonderFull',
                'main_id' => 1,
                'sort_code' => '18'
            ],
            [
                'name' =>'ယိုးဒယား',
                'main_id' => 1,
                'sort_code' => '19'
            ],
            [
                'name' =>'MK',
                'main_id' => 1,
                'sort_code' =>'20'
            ],
            [
                'name' =>'ယိုးဒယား (တဝက်)',
                'main_id' => 1,
                'sort_code' => '21'
            ],
            [
                'name' =>'CP တောင်ပံ',
                'main_id' => 1,
                'sort_code' => '22'
            ],
            [
                'name' =>'PFP (2)',
                'main_id' => 1,
                'sort_code' => '23'
            ],
            [
                'name' =>'ယိုးဒယား အသစ်',
                'main_id' => 1,
                'sort_code' =>'24'
            ],
            [
                'name' => 'china',
                'main_id' => 1,
                'sort_code' => '1'
            ],
            [
                'name' =>'တရုတ်',
                'main_id' => 2,
                'sort_code' => '2020'
            ],
            [
                'name' =>'spicy',
                'main_id' => 2,
                'sort_code' => '2040'
            ],
            [
                'name' =>'ယိုးဒယားအသစ်',
                'main_id' => 2,
                'sort_code' =>'2030'
            ],
            [
                'name' =>'တခြားအသစ်',
                'main_id' => 2,
                'sort_code' =>'2050'
            ],
            [
                'name' =>'new',
                'main_id' => 2,
                'sort_code' =>'2060'
            ],
            [
                'name' =>'new1',
                'main_id' => 2,
                'sort_code' =>'2070'
            ],
            [
                'name' =>'Other',
                'main_id' => 3,
                'sort_code' =>'208'
            ],
            [
                'name' =>'ယိုးဒယား',
                'main_id' => 1,
                'sort_code' =>'209'
            ],
        ];

        foreach ($item_subs as $sub) {
            ItemSub::create([
                'item_main_id' => $sub['main_id'],
                'item_sub_name' => $sub['name'],
                'item_sub_code' => $sub['sort_code'],
                'created_user_id' => 1,
            ]);
        }
    }
}
