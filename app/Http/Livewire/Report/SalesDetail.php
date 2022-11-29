<?php

namespace App\Http\Livewire\Report;

use App\Exports\SalesDetailExport;
use App\Models\SaleDetail;
use App\Traits\WithPrinting;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

class SalesDetail extends Component
{
    // use AuthorizesRequests;
    use WithPrinting;

    public $search = '';
    public $saleDetails;
    public $dateFrom;
    public $dateTo;
    public $selectedGroups = [1, 2, 3];

    public function export()
    {
        $data['date_from'] = $this->dateFrom;
        $data['date_to'] = $this->dateTo;
        $data['saleDetails'] = $this->saleDetails;

        $name = 'Sales-Detail-Report';
        $printOutTime = now()->format('Y_m_d_Hi');
        $name = "{$printOutTime}_$name.xlsx";

        return Excel::download(new SalesDetailExport($data), $name);
    }

    public function print()
    {
        $data['date_from'] = $this->dateFrom;
        $data['date_to'] = $this->dateTo;
        $data['saleDetails'] = $this->saleDetails;
        return $this->printToPDF('pdf.sales-detail-pdf', $data, today()->toDateString(), "Sales-Detail", 'L');
    }

    public function mount()
    {
        // $this->authorize('view reports');
        $this->dateFrom = today()->subDay()->toDateString();
        $this->dateTo = today()->toDateString();
    }

    public function hydrate()
    {
        $this->saleDetails = SaleDetail::with(['item', 'sale'])
        ->select('item_id', DB::raw('sum(( price * qty ) - discount_amount) as total_sale, sum(qty) as total_qty'))
        ->when(strlen($this->search) > 1 ? $this->search : false, function ($query) {
            $query->whereHas('item', function ($query) {
                $query->where('item_code', 'like', '%' . $this->search . '%')
                ->orWhere('item_name', 'like', '%' . $this->search . '%');
            });
        })
        ->whereHas('sale', function ($query) {
            $query->where('sale_date', '>=', $this->dateFrom)
            ->where('sale_date', '<=', $this->dateTo);
        })
        ->groupBy('item_id')
        ->get();
    }

    public function render()
    {
        $this->saleDetails = SaleDetail::with(['item', 'sale'])
        ->select('item_id', DB::raw('sum(( price * qty ) - discount_amount) as total_sale, sum(qty) as total_qty'))
        ->when(strlen($this->search) > 1 ? $this->search : false, function ($query) {
            $query->whereHas('item', function ($query) {
                $query->where('item_code', 'like', '%' . $this->search . '%')
                ->orWhere('item_name', 'like', '%' . $this->search . '%');
            });
        })
        ->whereHas('sale', function ($query) {
            $query->where('sale_date', '>=', $this->dateFrom)
            ->where('sale_date', '<=', $this->dateTo);
        })
        ->groupBy('item_id')
        ->get();

        return view('livewire.report.sales-detail');
    }
}
