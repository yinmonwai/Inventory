<?php

namespace App\Http\Livewire\Customer;

use App\Models\Customer;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Edit extends Component
{
    use AuthorizesRequests;

    // Customer Fills
    public $customer_id;
    public $customer_name;
    public $phone;
    public $email;
    public $address;
    public $credit_day;
    public $credit_amt;
    public $opening_credit_amt;
    public $original_opening_credit_amt;
    public $updated_user_id;

    public $showCustomerEditForm = false;

    protected $listeners = ['editCustomer'];

    protected function rules()
    {
        return [
            'customer_name' => 'required|string',
            'phone' => 'nullable|string|min:8',
            'email' => 'nullable|email|unique:customers,email,' . $this->customer_id,
            'address' => 'nullable|string',
            'credit_day' => 'nullable|integer',
            'credit_amt' => 'nullable|numeric|between:0,999999999.99',
            'opening_credit_amt' => 'nullable|numeric|between:0,999999999.99',
            'updated_user_id' => 'required|integer'
        ];
    }

    public function update()
    {
        $this->updated_user_id = auth()->id();

        if (empty($this->credit_day)) {
            $this->credit_day = null;
        }

        if (empty($this->credit_amt)) {
            $this->credit_amt = 0;
        }

        if (empty($this->opening_credit_amt)) {
            $this->opening_credit_amt = 0;
        }

        $this->validate();
        DB::transaction(function () {
            $customer = Customer::find($this->customer_id);
            $customer->update([
                'customer_name' => $this->customer_name,
                'phone' => $this->phone,
                'email' => $this->email,
                'address' => $this->address,
                'credit_day' => $this->credit_day,
                'credit_amt' => $this->credit_amt,
                'updated_user_id' => $this->updated_user_id,
            ]);
            $customer->increment('opening_credit_amt', ($this->opening_credit_amt - $this->original_opening_credit_amt));
            $customer->increment('current_credit_amt', ($this->opening_credit_amt - $this->original_opening_credit_amt));

            $this->emit('customerUpdated');
            $this->showCustomerEditForm = false;
        });
    }

    public function editCustomer(Customer $customer)
    {
        $this->authorize('update', $customer);

        $this->resetValidation();
        $this->reset();

        $this->fill($customer);
        $this->customer_id = $customer->id;
        $this->original_opening_credit_amt = $customer->opening_credit_amt;

        $this->showCustomerEditForm = true;
    }
}
