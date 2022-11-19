<?php

namespace App\Traits;

use App\Models\Sale;

trait WithInvoicing
{
    public function getInvoiceNo()
    {
        $userCode = strtoupper(auth()->user()->user_code);
        $todaySales = Sale::whereDate('created_at', today())->orderBy('created_at')->get();
        if ($todaySales->count() > 0) {
            $lastInvoice = $todaySales->last()->invoice_no;
            $lastD = (int) substr($lastInvoice, -4, 4);
            $padded = sprintf("%04d", $lastD + 1);
            return $userCode . today()->format('ymd') . $padded;
        } else {
            return $userCode . today()->format('ymd') . '0001';
        }
    }
}
