<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemSub extends Model
{
    use HasFactory;

    public function itemMain()
    {
        return $this->belongsTo(ItemMain::class);
    }
    public function items()
    {
        return $this->hasMany(Item::class);
    }
}
