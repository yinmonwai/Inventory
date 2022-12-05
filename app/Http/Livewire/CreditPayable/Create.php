<?php

namespace App\Http\Livewire\CreditPayable;

use App\Models\PurchaseCreditSettle;
use App\Models\Supplier;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Create extends Component
{
    use AuthorizesRequests;

    public $supplier;
    public $suppliers;
    public $current_credit_amt;
    public $supplierSearch = '';
    public $selectedSupplierId;
    public $pcs; // SalesCreditSettle
    public $showPurchaseCreditSettleCreateForm = false;

    protected $listeners = ['createPurchaseCreditSettle'];

    protected $rules = [
        'pcs.payment_date' => 'required|date',
        'pcs.supplier_id' => 'required|numeric',
        'pcs.amount' => 'required|numeric|between:0,999999999.99',
        'pcs.remark' => 'nullable|string',
        'pcs.created_user_id' => 'required|numeric'
    ];

    public function create()
    {
        $this->validate();

        DB::transaction(function () {
            $this->pcs->save();
            $this->supplier->decrement('current_credit_amt', $this->pcs->amount);
            $this->emit('reloadCreditPayables');
            $this->showPurchaseCreditSettleCreateForm = false;
        });
    }

    public function createPurchaseCreditSettle()
    {
        $this->authorize('create', PurchaseCreditSettle::class);
        $this->resetValidation();
        $this->reset();

        $this->pcs = new PurchaseCreditSettle();
        $this->pcs->created_user_id = auth()->id();
        $this->pcs->payment_date = today()->toDateString();

        $this->showPurchaseCreditSettleCreateForm = true;
    }

    public function setFirstResult()
    {
        $this->supplier = $this->suppliers->first();
        $this->supplierSearch = $this->supplier->supplier_name;
        $this->selectedSupplierId = $this->supplier->id;
        $this->pcs->supplier_id = $this->supplier->id;
        $this->current_credit_amt = $this->supplier->current_credit_amt;
    }

    public function setSupplier(Supplier $supplier)
    {
        $this->supplier = $supplier;
        $this->supplierSearch = $supplier->supplier_name;
        $this->selectedSupplierId = $supplier->id;
        $this->pcs->supplier_id = $supplier->id;
        $this->current_credit_amt = $supplier->current_credit_amt;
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
        return view('livewire.credit-payable.create');
    }
}
