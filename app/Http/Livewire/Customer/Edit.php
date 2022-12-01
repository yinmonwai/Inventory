<?php

namespace App\Http\Livewire\Customer;

use App\Models\Customer;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class Edit extends Component
{
    use AuthorizesRequests;

    public $customer;
    public $showCustomerEditForm = false;

    protected $listeners = ['editCustomer'];

    protected function rules()
    {
        return [
            'customer.customer_name' => 'required|string',
            'customer.phone' => 'nullable|string|min:8',
            'customer.email' => 'nullable|email|unique:customers,email,' . $this->customer->id,
            'customer.address' => 'nullable|string',
            'customer.credit_day' => 'nullable|integer',
            'customer.credit_amt' => 'nullable|numeric|between:0,999999999.99',
            'customer.opening_credit_amt' => 'nullable|numeric|between:0,999999999.99',
            'customer.current_credit_amt' => 'nullable|numeric|between:0,999999999.99',
            'customer.created_user_id' => 'required|nullable'
        ];
    }

    public function update()
    {
        $this->validate();
        if (empty($this->customer->credit_day)) {
            $this->customer->credit_day = null;
        }

        if (empty($this->customer->credit_amt)) {
            $this->customer->credit_amt = 0;
        }

        if (empty($this->customer->current_credit_amt)) {
            $this->customer->current_credit_amt = 0;
        }

        $this->customer->update();
        $this->emit('customerUpdated');
        $this->showCustomerEditForm = false;
    }

    public function editCustomer(Customer $customer)
    {
        $this->authorize('update', $customer);

        $this->resetValidation();
        $this->reset();

        $this->customer = $customer;
        $this->customer->created_user_id = auth()->id();

        $this->showCustomerEditForm = true;
    }
}
