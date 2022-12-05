<?php

namespace App\Http\Livewire\CreditPayable;

use App\Models\PurchaseCreditSettle;
use App\Models\Supplier;
use Livewire\Component;

class Index extends Component
{
    public $date_from;
    public $date_to;
    public $supplierSearch = '';
    public $selectedSupplierId;
    public $suppliers;

    protected $listeners = ['reloadCreditPayables' => '$refresh'];

    public function mount()
    {
        $this->suppliers = Supplier::all('id', 'supplier_name');
        $this->date_from = today()->subDay(1)->toDateString();
        $this->date_to = today()->toDateString();
    }

    public function setFirstResult()
    {
        $supplier = $this->suppliers->first();
        $this->supplierSearch = $supplier->supplier_name;
        $this->selectedSupplierId = $supplier->id;
    }

    public function setSupplier($id, $name)
    {
        $this->supplierSearch = $name;
        $this->selectedSupplierId = $id;
    }

    public function render()
    {
        $this->suppliers = Supplier::select('id', 'supplier_name')
        ->when(strlen($this->supplierSearch) > 2 ? $this->supplierSearch : false, function ($query) {
            $query->where('supplier_name', 'like', '%' . $this->supplierSearch . '%');
        })
        ->orderBy('supplier_name')
        ->get();

        return view('livewire.credit-payable.index', [
            'pcss' => PurchaseCreditSettle::with('supplier')
            ->when($this->selectedSupplierId, function ($query) {
                $query->where('supplier_id', $this->selectedSupplierId);
            })
            ->whereDate('payment_date', '>=', $this->date_from)
            ->whereDate('payment_date', '<=', $this->date_to)
            ->get()
        ]);
    }
}
