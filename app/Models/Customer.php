<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $guarded = [];

    // public function creditAmt(): Attribute
    // {
    //     return Attribute::make(
    //         get: fn ($value) => number_format($value),
    //     );
    // }

    // public function openingCreditAmt(): Attribute
    // {
    //     return Attribute::make(
    //         get: fn ($value) => number_format($value),
    //     );
    // }

    // public function currentCreditAmt(): Attribute
    // {
    //     return Attribute::make(
    //         get: fn ($value) => number_format($value),
    //     );
    // }
}
