<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function expenseType()
    {
        return $this->belongsTo(ExpenseType::class);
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
