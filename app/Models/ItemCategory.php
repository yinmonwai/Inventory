<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemCategory extends Model
{
    use HasFactory;

    public function items()
    {
        // return $this->hasMany(Item::class);
        return $this->belongsToMany(Item::class);
    }

    public function itemSubCategory()
    {
        return $this->hasMany(ItemCategory::class, 'parent_id');
    }
}
