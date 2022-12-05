<?php

namespace App\Http\Livewire\CreditReceivable;

use App\Models\Customer;
use App\Models\SalesCreditSettle;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Edit extends Component
{
    use AuthorizesRequests;

    public $sales_credit_settle_id;
    public $payment_date;
    public $customer_id;
    public $original_customer_id;
    public $amount;
    public $original_amount;
    public $remark;
    public $updated_user_id;


    public $customer;
    public $customers;
    public $current_credit_amt;
    public $customerSearch = '';
    public $selectedCustomerId;
    public $scs; // SalesCreditSettle
    public $showSalesCreditSettleEditForm = false;

    public $customerChanged = false;

    protected $listeners = ['updateSalesCreditSettle'];

    protected $rules = [
        'payment_date' => 'required|date',
        'customer_id' => 'required|numeric',
        'amount' => 'required|numeric|between:0,999999999.99',
        'remark' => 'nullable|string',
        'updated_user_id' => 'required|numeric'
    ];

    public function update()
    {
        $this->validate();

        DB::transaction(function () {
            $salesCreditSettle = SalesCreditSettle::find($this->sales_credit_settle_id);
            $salesCreditSettle->update([
                'payment_date' => $this->payment_date,
                'customer_id' => $this->customer_id,
                'amount' => $this->amount,
                'remark' => $this->remark,
                'updated_user_id' => auth()->id()
            ]);

            if ($this->customerChanged) {
                Customer::find($this->original_customer_id)->increment('current_credit_amt', $this->original_amount);
                $this->customer->decrement('current_credit_amt', $this->amount);
            } else {
                $this->customer->decrement('current_credit_amt', $this->amount - $this->original_amount);
            }

            $this->emit('reloadCreditReceivables');
            $this->showSalesCreditSettleEditForm = false;
        });
    }

    public function updateSalesCreditSettle(SalesCreditSettle $salesCreditSettle)
    {
        $this->authorize('update', $salesCreditSettle);

        $this->resetValidation();
        $this->reset();

        $this->fill($salesCreditSettle);
        $this->sales_credit_settle_id = $salesCreditSettle->id;
        $this->original_amount = $this->amount;
        $this->original_customer_id = $this->customer_id;

        $this->customer = $salesCreditSettle->customer;
        $this->customerSearch = $this->customer->customer_name;
        $this->selectedCustomerId = $this->customer->id;
        $this->current_credit_amt = $this->customer->current_credit_amt;
        $this->updated_user_id = auth()->id();

        $this->showSalesCreditSettleEditForm = true;
    }

    public function setFirstResult()
    {
        $this->customer = $this->customers->first();
        $this->customerSearch = $this->customer->customer_name;
        $this->selectedCustomerId = $this->customer->id;
        $this->current_credit_amt = $this->customer->current_credit_amt;
        $this->customer_id = $this->customer->id;
        if ($this->customer_id !== $this->original_customer_id) {
            $this->customerChanged = true;
        } else {
            $this->customerChanged = false;
        }
    }

    public function setSupplier(Customer $customer)
    {
        $this->customer = $customer;
        $this->customerSearch = $customer->customer_name;
        $this->selectedCustomerId = $customer->id;
        $this->current_credit_amt = $customer->current_credit_amt;
        $this->customer_id = $customer->id;
        if ($this->customer_id !== $this->original_customer_id) {
            $this->customerChanged = true;
        } else {
            $this->customerChanged = false;
        }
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

        return view('livewire.credit-receivable.edit');
    }
}
