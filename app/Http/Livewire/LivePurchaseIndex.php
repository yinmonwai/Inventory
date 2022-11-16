<?php

namespace App\Http\Livewire;

use App\Models\Purchase;
use App\Traits\WithPrinting;
use Livewire\Component;

class LivePurchaseIndex extends Component
{
    use WithPrinting;

    public $search = '';
    public $fromDate;
    public $toDate;

    protected $listeners = ['reloadPurchases' => '$refresh'];

    public function mount()
    {
        $this->fromDate = today()->toDateString();
        $this->toDate = today()->toDateString();
    }

    public function render()
    {
        return view('livewire.live-purchase-index', [
        'purchases' => Purchase::with('supplier')->when(strlen($this->search) > 1 ? $this->search : false, function ($query) {
            $query->where(function ($query) {
                $query->where('invoice_no', 'like', '%' . $this->search . '%')
                ->orWhereHas('supplier', function ($query) {
                    $query->where('supplier_name', 'like', '%'.$this->search . '%');
                });
            });
        })
        ->whereDate('purchase_date', '>=', $this->fromDate)
        ->whereDate('purchase_date', '<=', $this->toDate)
        ->get()
    ]);
    }
}
