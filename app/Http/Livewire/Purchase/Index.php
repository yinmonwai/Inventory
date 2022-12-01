<?php

namespace App\Http\Livewire\Purchase;

use App\Models\Purchase;
use App\Traits\WithPrinting;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class Index extends Component
{
    use AuthorizesRequests;
    use WithPrinting;

    public $search = '';
    public $fromDate;
    public $toDate;

    protected $listeners = ['reloadPurchases' => '$refresh'];

    public function printInvoice(Purchase $purchase)
    {
        $data = [];
        $data['invoice_no'] = $purchase->invoice_no;
        $data['supplier_name'] = $purchase->supplier_id ? $purchase->supplier->supplier_name : 'Main Store';
        $data['date'] = $purchase->purchase_date;
        $data['sub_total'] = $purchase->sub_total;
        $data['discount_amount'] = $purchase->discount_amount;
        $data['tax_amount'] = $purchase->tax_amount;
        $data['total'] = $purchase->total;
        $data['payment'] = $purchase->payment;
        $data['balance'] = $purchase->total - $purchase->payment;
        $data['purchaseDetails'] = $purchase->purchaseDetails;

        return $this->printToPDF('pdf.index-purchase-invoice-pdf', $data, today()->toDateString(), "Purchase_Invoice_{$purchase->invoice_no}", 'P', 'A5');
    }

    public function mount()
    {
        $this->authorize('viewAny', Purchase::class);
        $this->fromDate = today()->toDateString();
        $this->toDate = today()->toDateString();
    }

    public function render()
    {
        return view('livewire.purchase.index', [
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
