<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaleDeleteLog extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected function deleteDate(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => $value = today()->toDateString(),
        );
    }
}
