<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemMain extends Model
{
    use HasFactory;

    public function itemSubs()
    {
        return $this->hasMany(ItemSub::class);
    }
}
