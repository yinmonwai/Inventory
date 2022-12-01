<?php

namespace App\Http\Livewire\Sale;

use App\Models\Item;
use App\Models\Sale;
use App\Models\SaleDeleteLog;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Delete extends Component
{
    use AuthorizesRequests;

    public $sale;
    public $showSaleDeleteModal = false;

    protected $listeners = ['deleteSale'];

    public function delete()
    {
        DB::transaction(function () {
            $customer = $this->sale->customer;
            $saleDetails = $this->sale->saleDetails;


            foreach ($saleDetails as $detail) {
                Item::find($detail->item_id)->increment('current_qty', $detail->qty);
            }

            if ($this->sale->payment_type_id == 2) {
                $customer->decrement('current_credit_amt', $this->sale->total - $this->sale->payment);
            }

            SaleDeleteLog::create([
                'delete_date' => today()->toDateString(),
                'store_id' => $this->sale->store_id,
                'sale_date' => $this->sale->sale_date,
                'invoice_no' => $this->sale->invoice_no,
                'customer_id' => $this->sale->customer_id,
                'sub_total' => $this->sale->sub_total,
                'discount' => $this->sale->discount,
                'discount_amount' => $this->sale->discount_amount,
                'tax' => $this->sale->tax,
                'tax_amount' => $this->sale->tax_amount,
                'total' => $this->sale->total,
                'due_date' => $this->sale->due_date,
                'is_paid' => $this->sale->is_paid,
                'payment_date' => $this->sale->payment_date,
                'payment_type_id' => $this->sale->payment_type_id,
                'created_user_id' => auth()->id(),
            ]);

            $this->sale->delete();

            $this->showSaleDeleteModal = false;
            $this->emit('reloadSales');
        });
    }

    public function deleteSale(Sale $sale)
    {
        $this->authorize('delete', $sale);
        $this->reset();
        $this->sale = $sale;
        $this->showSaleDeleteModal = true;
    }

    public function render()
    {
        return view('livewire.sale.delete');
    }
}
