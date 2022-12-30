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

            'sale credit' => [
                'view sale credit settles',
                'add sale credit settle',
                'edit sale credit settle',
                'delete sale credit settle',
            ],

            'purchase credit' => [
                'view purchase credit settles',
                'add purchase credit settle',
                'edit purchase credit settle',
                'delete purchase credit settle',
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
            ],

            'user' => [
                'view any users',
                'view user',
                'add user',
                'edit user',
                'delete user',
                'download database',
            ],

            'role' => [
                'view roles',
                'add role',
                'edit role',
                'delete role',
            ],

            'store' => [
                'edit store',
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
