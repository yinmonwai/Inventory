<?php

namespace App\Http\Livewire\Supplier;

use App\Models\Supplier;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class Create extends Component
{
    use AuthorizesRequests;

    public $supplier;

    public $showSupplierCreateForm = false;

    protected $listeners = ['createSupplier'];

    protected $rules = [
        'supplier.supplier_name' => 'required|string',
        'supplier.phone' => 'nullable|string',
        'supplier.email' => 'nullable|email|unique:suppliers,email',
        'supplier.address' => 'nullable|string',
        'supplier.credit_day' => 'nullable|integer',
        'supplier.credit_amt' => 'nullable|numeric|between:0,999999999.99',
        'supplier.opening_credit_amt' => 'nullable|numeric|between:0,999999999.99',
        'supplier.created_user_id' => 'nullable|integer',
    ];


    public function create()
    {
        $this->supplier->created_user_id = auth()->id();

        if (empty($this->supplier->credit_day)) {
            $this->supplier->credit_day = 0;
        }

        if (empty($this->supplier->credit_amt)) {
            $this->supplier->credit_amt = 0;
        }

        if (empty($this->supplier->opening_credit_amt)) {
            $this->supplier->opening_credit_amt = 0;
        } else {
            $this->supplier->current_credit_amt = $this->supplier->opening_credit_amt;
        }

        $this->validate();

        $this->supplier->save();

        $this->emit('supplierCreated');
        $this->showSupplierCreateForm = false;
    }

    public function createSupplier()
    {
        $this->authorize('create', Supplier::class);

        $this->resetValidation();
        $this->reset();

        $this->supplier = new Supplier();

        $this->showSupplierCreateForm = true;
    }

    public function render()
    {
        return view('livewire.supplier.create');
    }
}
