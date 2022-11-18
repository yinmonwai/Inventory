<?php

namespace App\Http\Livewire\Sale;

use App\Models\Item;
use App\Models\Sale;
use App\Models\SaleDetail;
use Illuminate\Queue\Listener;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Delete extends Component
{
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

            $this->sale->delete();

            $this->showSaleDeleteModal = false;
            $this->emit('reloadSales');
        });
    }

    public function deleteSale(Sale $sale)
    {
        $this->reset();
        $this->sale = $sale;
        $this->showSaleDeleteModal = true;
    }

    public function render()
    {
        return view('livewire.sale.delete');
    }
}
