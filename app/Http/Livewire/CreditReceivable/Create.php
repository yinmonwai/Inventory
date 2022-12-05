<?php

namespace App\Http\Livewire\CreditReceivable;

use App\Models\Customer;
use App\Models\SalesCreditSettle;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Create extends Component
{
    public $customer;
    public $scs; // SalesCreditSettle
    public $showReceivableCreditSettleForm = false;

    protected $listeners = ['settleCreditReceivable'];

    protected $rules = [
        'scs.payment_date' => 'required|date',
        'scs.customer_id' => 'required|numeric',
        'scs.amount' => 'required|numeric|between:0,999999999.99',
        'scs.created_user_id' => 'required|numeric'
    ];

    public function create()
    {
        $this->validate();

        DB::transaction(function () {
            $this->scs->save();
            $this->customer->decrement('current_credit_amt', $this->scs->amount);
            $this->emit('reloadCreditReceivables');
        });
    }

    public function settleCreditReceivable(Customer $customer)
    {
        $this->customer = $customer;
        $this->scs = new SalesCreditSettle();
        $this->scs->customer_id = $customer->id;
        $this->scs->created_user_id = auth()->id();
        $this->scs->payment_date = today()->toDateString();

        $this->showReceivableCreditSettleForm = true;
    }

    public function render()
    {
        return view('livewire.credit-receivable.create');
    }
}
