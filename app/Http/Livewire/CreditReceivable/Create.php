<?php

namespace App\Http\Livewire\CreditReceivable;

use App\Models\Customer;
use App\Models\SalesCreditSettle;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Create extends Component
{
    use AuthorizesRequests;

    public $customer;
    public $customers;
    public $current_credit_amt;
    public $customerSearch = '';
    public $selectedCustomerId;
    public $scs; // SalesCreditSettle
    public $showSalesCreditSettleCreateForm = false;

    protected $listeners = ['createSalesCreditSettle'];

    protected $rules = [
        'scs.payment_date' => 'required|date',
        'scs.customer_id' => 'required|numeric',
        'scs.amount' => 'required|numeric|between:0,999999999.99',
        'scs.remark' => 'nullable|string',
        'scs.created_user_id' => 'required|numeric'
    ];

    public function create()
    {
        $this->validate();

        DB::transaction(function () {
            $this->scs->save();
            $this->customer->decrement('current_credit_amt', $this->scs->amount);
            $this->emit('reloadCreditReceivables');
            $this->showSalesCreditSettleCreateForm = false;
        });
    }

    public function createSalesCreditSettle()
    {
        $this->authorize('create', SalesCreditSettle::class);
        $this->resetValidation();
        $this->reset();

        $this->scs = new SalesCreditSettle();
        $this->scs->created_user_id = auth()->id();
        $this->scs->payment_date = today()->toDateString();

        $this->showSalesCreditSettleCreateForm = true;
    }

    public function setFirstResult()
    {
        $this->customer = $this->customers->first();
        $this->customerSearch = $this->customer->customer_name;
        $this->selectedCustomerId = $this->customer->id;
        $this->scs->customer_id = $this->customer->id;
        $this->current_credit_amt = $this->customer->current_credit_amt;
    }

    public function setSupplier(Customer $customer)
    {
        $this->customer = $customer;
        $this->customerSearch = $customer->customer_name;
        $this->selectedCustomerId = $customer->id;
        $this->scs->customer_id = $customer->id;
        $this->current_credit_amt = $customer->current_credit_amt;
    }

    public function render()
    {
        $this->customers = Customer::select('id', 'customer_name')
        ->when(strlen($this->customerSearch) > 2 ? $this->customerSearch : false, function ($query) {
            $query->where('customer_name', 'like', '%' . $this->customerSearch . '%');
        })
        ->where('current_credit_amt', '>', 0)
        ->orderBy('customer_name')
        ->get();

        return view('livewire.credit-receivable.create');
    }
}
