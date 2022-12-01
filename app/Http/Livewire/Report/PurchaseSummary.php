<?php

namespace App\Http\Livewire\Report;

use App\Exports\PurchaseSummaryExport;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Traits\WithPrinting;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

class PurchaseSummary extends Component
{
    use AuthorizesRequests;
    use WithPrinting;

    public $suppliers;
    public $selectedSupplierId;
    public $dateFrom;
    public $dateTo;
    public $purchaseSummary;
    public $supplierSearch = '';

    public function export()
    {
        $data['date_from'] = $this->dateFrom;
        $data['date_to'] = $this->dateTo;
        $data['filters'] = empty($this->supplierSearch) ? 'All Suppliers' : $this->supplierSearch;
        $data['purchaseSummary'] = $this->purchaseSummary;

        $name = 'Purchase-Summary-Report';
        $printOutTime = now()->format('Y_m_d_Hi');
        $name = "{$printOutTime}_$name.xlsx";

        return Excel::download(new PurchaseSummaryExport($data), $name);
    }

    public function print()
    {
        $data['date_from'] = $this->dateFrom;
        $data['date_to'] = $this->dateTo;
        $data['filters'] = empty($this->supplierSearch) ? 'All Suppliers' : $this->supplierSearch;
        $data['purchaseSummary'] = $this->purchaseSummary;
        return $this->printToPDF('pdf.purchase-summary-pdf', $data, today()->toDateString(), "Purchase-Summary", 'L');
    }

    public function hydrate()
    {
        $this->purchaseSummary = $this->getPurchaseSummary();
    }

    public function mount()
    {
        $this->authorize('view reports');
        $this->dateFrom = today()->subDay()->toDateString();
        $this->dateTo = today()->toDateString();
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
        $this->purchaseSummary = $this->getPurchaseSummary();

        $this->suppliers = Supplier::select('id', 'supplier_name')
        ->when(strlen($this->supplierSearch) > 2 ? $this->supplierSearch : false, function ($query) {
            $query->where('supplier_name', 'like', '%' . $this->supplierSearch . '%');
        })
        ->orderBy('supplier_name')
        ->get();

        return view('livewire.report.purchase-summary');
    }

    public function getPurchaseSummary()
    {
        return Purchase::select('id', 'invoice_no', 'purchase_date', 'supplier_id', DB::raw('
					case
					when payment_type_id = 1 then total
					else 0
					end as cash,
					case
					when payment_type_id = 2 then total
					else 0
					end as credit,
					total as total_amount
				'))
                ->with('supplier:id,supplier_name')
                ->whereDate('purchase_date', '>=', $this->dateFrom)
                ->whereDate('purchase_date', '<=', $this->dateTo)
                ->when($this->selectedSupplierId, function ($query) {
                    $query->where('supplier_id', $this->selectedSupplierId);
                })
                ->get();
        // return DB::select(
        //     "SELECT purchases.id, invoice_no, suppliers.supplier_name as supplier, purchase_date,
        // 	  case
        // 		when payment_type_id = 1 then total
        // 		else 0
        // 	  end as 'cash',
        // 	  case
        // 		when payment_type_id = 2 then total
        // 		else 0
        // 	  end as 'credit',
        // 	  total as 'total_amount'
        // 	from
        // 	  purchases
        // 	  left join suppliers on suppliers.id = purchases.supplier_id
        // 	  where convert(purchase_date, date) >= '$this->dateFrom'
        // 	  and convert(purchase_date, date) <= '$this->dateTo'
        // 	"
        // );
    }
}
