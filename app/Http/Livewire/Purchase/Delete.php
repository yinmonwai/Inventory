<?php

namespace App\Http\Livewire\Purchase;

use App\Models\Item;
use App\Models\Purchase;
use App\Models\PurchaseDeleteLog;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Delete extends Component
{
    public $purchase;
    public $showPurchaseDeleteModal = false;

    protected $listeners = ['deletePurchase'];

    public function delete()
    {
        DB::transaction(function () {
            $supplier = $this->purchase->supplier;

            $purchaseDetails = $this->purchase->purchaseDetails;

            foreach ($purchaseDetails as $detail) {
                Item::find($detail->item_id)->decrement('current_qty', $detail->qty);
            }

            if ($supplier) {
                if ($this->purchase->payment_type_id == 2) {
                    $supplier->decrement('current_credit_amt', $this->purchase->total - $this->purchase->payment);
                }
            }

            PurchaseDeleteLog::create([
                'delete_date' => today()->toDateString(),
                'store_id' => $this->purchase->store_id,
                'purchase_date' => $this->purchase->purchase_date,
                'invoice_no' => $this->purchase->invoice_no,
                'supplier_id' => $this->purchase->supplier_id,
                'sub_total' => $this->purchase->sub_total,
                'discount' => $this->purchase->discount,
                'discount_amount' => $this->purchase->discount_amount,
                'tax' => $this->purchase->tax,
                'tax_amount' => $this->purchase->tax_amount,
                'total' => $this->purchase->total,
                'due_date' => $this->purchase->due_date,
                'is_paid' => $this->purchase->is_paid,
                'payment_date' => $this->purchase->payment_date,
                'payment_type_id' => $this->purchase->payment_type_id,
                'created_user_id' => auth()->id(),
            ]);

            $this->purchase->delete();

            $this->showPurchaseDeleteModal = false;
            $this->emit('reloadPurchases');
        });
    }

    public function deletePurchase(Purchase $purchase)
    {
        $this->reset();
        $this->purchase = $purchase;
        $this->showPurchaseDeleteModal = true;
    }

    public function render()
    {
        return view('livewire.purchase.delete');
    }
}
