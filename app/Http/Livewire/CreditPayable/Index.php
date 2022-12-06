<?php

namespace App\Http\Livewire\CreditPayable;

use App\Exports\PurchasesCreditSettleExport;
use App\Models\PurchaseCreditSettle;
use App\Models\Supplier;
use App\Traits\WithPrinting;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

class Index extends Component
{
    use WithPrinting;

    public $pcss;
    public $date_from;
    public $date_to;
    public $supplierSearch = '';
    public $selectedSupplierId;
    public $suppliers;

    protected $listeners = ['reloadCreditPayables' => '$refresh'];

    public function export()
    {
        $data['date_from'] = $this->date_from;
        $data['date_to'] = $this->date_to;
        $data['filter'] = $this->selectedSupplierId ? $this->suppliers->where('id', $this->selectedSupplierId)->first()->supplier_name : null;
        $data['pcss'] = $this->pcss;

        $name = 'Purchase-Credit-Settle';
        $printOutTime = now()->format('Y_m_d_Hi');
        $name = "{$printOutTime}_$name.xlsx";

        return Excel::download(new PurchasesCreditSettleExport($data), $name);
    }

    public function print()
    {
        $date = now()->format('Y-m-d');

        $data['fromDate'] = $this->date_from;
        $data['toDate'] = $this->date_to;
        $data['filter'] = $this->selectedSupplierId ? $this->suppliers->where('id', $this->selectedSupplierId)->first()->supplier_name : null;
        $data['pcss'] = $this->pcss;

        return $this->printToPDF('pdf.purchases-credit-settles-pdf', $data, $date, 'Purchase-Credit-Settle-List', 'L');
    }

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
            'pcss' => $this->pcss = PurchaseCreditSettle::with('supplier')
            ->when($this->selectedSupplierId, function ($query) {
                $query->where('supplier_id', $this->selectedSupplierId);
            })
            ->whereDate('payment_date', '>=', $this->date_from)
            ->whereDate('payment_date', '<=', $this->date_to)
            ->get()
        ]);
    }
}
