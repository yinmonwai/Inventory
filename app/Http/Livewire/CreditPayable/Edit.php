<?php

namespace App\Http\Livewire\CreditPayable;

use App\Models\PurchaseCreditSettle;
use App\Models\Supplier;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Edit extends Component
{
    use AuthorizesRequests;

    public $purchase_credit_settle_id;
    public $payment_date;
    public $supplier_id;
    public $original_supplier_id;
    public $amount;
    public $original_amount;
    public $remark;
    public $updated_user_id;


    public $supplier;
    public $suppliers;
    public $current_credit_amt;
    public $supplierSearch = '';
    public $selectedSupplierId;
    public $pcs; // SalesCreditSettle
    public $showPurchaseCreditSettleEditForm = false;

    public $supplierChanged = false;

    protected $listeners = ['updatePurchaseCreditSettle'];

    protected $rules = [
        'payment_date' => 'required|date',
        'supplier_id' => 'required|numeric',
        'amount' => 'required|numeric|between:0,999999999.99',
        'remark' => 'nullable|string',
        'updated_user_id' => 'required|numeric'
    ];

    public function update()
    {
        $this->validate();

        DB::transaction(function () {
            $salesCreditSettle = PurchaseCreditSettle::find($this->purchase_credit_settle_id);
            $salesCreditSettle->update([
                'payment_date' => $this->payment_date,
                'supplier_id' => $this->supplier_id,
                'amount' => $this->amount,
                'remark' => $this->remark,
                'updated_user_id' => auth()->id()
            ]);

            if ($this->supplierChanged) {
                Supplier::find($this->original_supplier_id)->increment('current_credit_amt', $this->original_amount);
                $this->supplier->decrement('current_credit_amt', $this->amount);
            } else {
                $this->supplier->decrement('current_credit_amt', $this->amount - $this->original_amount);
            }

            $this->emit('reloadCreditPayables');
            $this->showPurchaseCreditSettleEditForm = false;
        });
    }

    public function updatePurchaseCreditSettle(PurchaseCreditSettle $purchaseCreditSettle)
    {
        $this->authorize('update', $purchaseCreditSettle);

        $this->resetValidation();
        $this->reset();

        $this->fill($purchaseCreditSettle);
        $this->purchase_credit_settle_id = $purchaseCreditSettle->id;
        $this->original_amount = $this->amount;
        $this->original_supplier_id = $this->supplier_id;

        $this->supplier = $purchaseCreditSettle->supplier;
        $this->supplierSearch = $this->supplier->supplier_name;
        $this->selectedSupplierId = $this->supplier->id;
        $this->current_credit_amt = $this->supplier->current_credit_amt;
        $this->updated_user_id = auth()->id();

        $this->showPurchaseCreditSettleEditForm = true;
    }

    public function setFirstResult()
    {
        $this->supplier = $this->suppliers->first();
        $this->supplierSearch = $this->supplier->supplier_name;
        $this->selectedSupplierId = $this->supplier->id;
        $this->current_credit_amt = $this->supplier->current_credit_amt;
        $this->supplier_id = $this->supplier->id;
        if ($this->supplier_id !== $this->original_supplier_id) {
            $this->supplierChanged = true;
        } else {
            $this->supplierChanged = false;
        }
    }

    public function setSupplier(Supplier $supplier)
    {
        $this->supplier = $supplier;
        $this->supplierSearch = $supplier->supplier_name;
        $this->selectedSupplierId = $supplier->id;
        $this->current_credit_amt = $supplier->current_credit_amt;
        $this->supplier_id = $supplier->id;
        if ($this->supplier_id !== $this->original_supplier_id) {
            $this->supplierChanged = true;
        } else {
            $this->supplierChanged = false;
        }
    }

    public function render()
    {
        $this->suppliers = Supplier::select('id', 'supplier_name')
        ->when(strlen($this->supplierSearch) > 2 ? $this->supplierSearch : false, function ($query) {
            $query->where('supplier_name', 'like', '%' . $this->supplierSearch . '%');
        })
        ->where('current_credit_amt', '>', 0)
        ->orderBy('supplier_name')
        ->get();

        return view('livewire.credit-payable.edit');
    }
}
