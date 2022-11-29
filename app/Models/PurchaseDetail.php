<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseDetail extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function purchase()
    {
        return $this->belongsTo(Purchase::class);
    }

    public function item()
    {
        return  $this->belongsTo(Item::class);
    }

    public function amount(): Attribute
    {
        return Attribute::make(
            get: function () {
                return $this->qty * $this->price;
            }
        );
    }
}
