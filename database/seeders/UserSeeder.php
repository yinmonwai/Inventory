<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        User::firstOrCreate([
            'store_id' => 1,
            'name' => 'Zayar Tun',
            'user_code' => 'ZT',
            'username' => 'zayar-tun',
            'gender' => 'male',
            'nrc' => '12/ABC(N)123456',
            'dob' => '1982-06-29',
            'email' => 'zay@exm.com',
            'email_verified_at' => now(),
            'phone' => fake()->phoneNumber,
            'address' => fake()->address,
            'password' => bcrypt('password'), // password
            'remember_token' => Str::random(10),
        ]);
    }
}
