<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function saleDetails()
    {
        return $this->hasMany(SaleDetail::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function paymentType()
    {
        return $this->belongsTo(PaymentType::class);
    }

    // public function invoiceNo(): Attribute
    // {
    //     return Attribute::make(
    //         set: function () {
    //             $todaySales = Sale::whereDate('created_at', today())->orderBy('created_at')->get();
    //             if ($todaySales->count() > 0) {
    //                 $lastInvoice = $todaySales->last()->invoice_no;
    //                 $lastD = (int) substr($lastInvoice, -4, 4);
    //                 $padded = sprintf("%04d", $lastD + 1);
    //                 return today()->format('ymd') . $padded;
    //             } else {
    //                 return today()->format('ymd') . '0001';
    //             }
    //         }
    //     );
    // }
}
