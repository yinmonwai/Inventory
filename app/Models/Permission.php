<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;

class Permission extends \Spatie\Permission\Models\Permission
{
    public static function defaultPermissions()
    {
        return [
            'sale' => [
                'view sales',
                'add sale',
                'edit sale',
                'delete sale',
            ],

            'purchase' => [
                'view purchases',
                'add purchase',
                'edit purchase',
                'delete purchase',
            ],

            'item' => [
                'view items',
                'add item',
                'edit item',
                'delete item',
            ],

            'category' => [
                'view categories',
                'add category',
                'edit category',
                'delete category',
            ],

            'customer' => [
                'view customers',
                'add customer',
                'edit customer',
                'delete customer',
            ],

            'supplier' => [
                'view suppliers',
                'add supplier',
                'edit supplier',
                'delete supplier',
            ],

            'expense' => [
                'view expenses',
                'add expense',
                'edit expense',
                'delete expense',
            ],

            'stockout' => [
                'view stockouts',
                'add stockout',
                'edit stockout',
                'delete stockout',
            ],

            'report' => [
                'view reports',
                // 'add report',
                // 'edit report',
                // 'delete report',
            ],

            'user' => [
                'view any users',
                'view user',
                'add user',
                'edit user',
                'delete user',
            ],

            'role' => [
                'view roles',
                'add role',
                'edit role',
                // 'delete role',
            ],
        ];
    }

    public function permissionName(): Attribute
    {
        return Attribute::make(
            get: function () {
                return ucwords($this->name);
            }
        );
    }
}
