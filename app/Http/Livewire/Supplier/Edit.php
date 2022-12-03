<?php

namespace App\Http\Livewire\Supplier;

use App\Models\Supplier;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Edit extends Component
{
    use AuthorizesRequests;

    public $supplier_id;
    public $supplier_name;
    public $phone;
    public $email;
    public $address;
    public $credit_day;
    public $credit_amt;
    public $opening_credit_amt;
    public $original_opening_credit_amt;
    public $updated_user_id;

    public $showSupplierEditForm = false;

    protected $listeners = ['editSupplier'];

    protected function rules()
    {
        return [
            'supplier_name' => 'required|string',
            'phone' => 'nullable|string',
            'email' => 'nullable|email|unique:suppliers,email,' . $this->supplier_id,
            'address' => 'nullable|string',
            'credit_day' => 'nullable|integer',
            'credit_amt' => 'nullable|numeric|between:0,999999999.99',
            'opening_credit_amt' => 'nullable|numeric|between:0,999999999.99',
            'updated_user_id' => 'nullable|integer',
        ];
    }

    public function update()
    {
        $this->updated_user_id = auth()->id();

        if (empty($this->credit_day)) {
            $this->credit_day = 0;
        }

        if (empty($this->credit_amt)) {
            $this->credit_amt = 0;
        }

        if (empty($this->opening_credit_amt)) {
            $this->opening_credit_amt = 0;
        }

        $this->validate();

        DB::transaction(function () {
            $supplier = Supplier::find($this->supplier_id);
            $supplier->update([
                'supplier_name' => $this->supplier_name,
                'phone' => $this->phone,
                'email' => $this->email,
                'address' => $this->address,
                'credit_day' => $this->credit_day,
                'credit_amt' => $this->credit_amt,
                'updated_user_id' => $this->updated_user_id,
            ]);
            $supplier->increment('opening_credit_amt', ($this->opening_credit_amt - $this->original_opening_credit_amt));
            $supplier->increment('current_credit_amt', ($this->opening_credit_amt - $this->original_opening_credit_amt));
        });

        $this->emit('supplierUpdated');
        $this->showSupplierEditForm = false;
    }

    public function editSupplier(Supplier $supplier)
    {
        $this->authorize('update', $supplier);

        $this->resetValidation();
        $this->reset();

        $this->fill($supplier);
        $this->supplier_id = $supplier->id;
        $this->original_opening_credit_amt = $supplier->opening_credit_amt;

        $this->showSupplierEditForm = true;
    }

    public function render()
    {
        return view('livewire.supplier.edit');
    }
}
