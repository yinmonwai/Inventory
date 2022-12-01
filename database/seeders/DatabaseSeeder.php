<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\Customer;
use App\Models\Item;
use App\Models\Permission;
use App\Models\Role;
use App\Models\Store;
use App\Models\Supplier;
use App\Models\User;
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
        if ($this->command->confirm('Set store with default data?', true)) {
            $this->command->call('migrate:fresh');
            $this->call(StoreTypeSeeder::class);
            $this->call(StoreSeeder::class);
        } else {
            $this->command->call('migrate:fresh');
            $isBranch = $this->command->confirm('Is store type is "Branch"?', true);
            $store_id = $this->command->ask('Enter Store Id:');
            $store_name = $this->command->ask('Name:');
            $phone = $this->command->ask('Phone:');
            $email = $this->command->ask('Email:');
            $address = $this->command->ask('Address:');
            $is_visible = $this->command->confirm('Store Detail Visible?', true);

            $this->call(StoreTypeSeeder::class);
            Store::create([
                'store_type_id' => $isBranch ? 2 : 1,
                'store_id' => $store_id,
                'store_name' =>$store_name,
                'phone' => $phone,
                'email' => $email,
                'address' => $address,
                'is_visible' => $is_visible ? true : false,
            ]);
        }

        $this->call(UserSeeder::class);

        // Roles & Permissions
        $permissions = Permission::defaultPermissions();

        foreach ($permissions as $key => $permission) {
            foreach ($permission as $perm) {
                Permission::firstOrCreate([
                    'name' => $perm,
                    'group_name' => $key
                ]);
            }
        }

        $roles = Role::defaultRoles();
        foreach ($roles as $role) {
            $role = Role::firstOrCreate(['name' => $role]);
            if ($role->name == 'Owner') {
                $role->syncPermissions(Permission::all());
                $this->command->info('Admin granted all the permissions');
            } else {
                $role->syncPermissions(Permission::where('name', 'LIKE', 'view_%')->get());
            }
        }

        $role = Role::where('name', 'Owner')->orWhere('name', 'Admin')->orWhere('name', 'Super Admin')->first();
        $user = User::first();
        $user->assignRole($role);
        $permissions = Permission::defaultPermissions();

        foreach ($permissions as $key => $permission) {
            foreach ($permission as $perm) {
                Permission::firstOrCreate([
                    'name' => $perm,
                    'group_name' => $key
                ]);
            }
        }

        $roles = Role::defaultRoles();
        foreach ($roles as $role) {
            $role = Role::firstOrCreate(['name' => $role]);
            if ($role->name == 'Owner') {
                $role->syncPermissions(Permission::all());
                $this->command->info('Admin granted all the permissions');
            } else {
                $role->syncPermissions(Permission::where('name', 'LIKE', 'view_%')->get());
            }
        }

        $role = Role::where('name', 'Owner')->orWhere('name', 'Admin')->orWhere('name', 'Super Admin')->first();
        $user = User::first();
        $user->assignRole($role);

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
