<?php

namespace App\Http\Livewire;

use App\Models\Inhouse;
use App\Models\SaleDetail;
use App\Models\ViewInformationInvoice;
use App\Traits\WithPrinting;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class LiveSalesDetailReport extends Component
{
    // use AuthorizesRequests;
    use WithPrinting;

    public $search = '';
    public $saleDetails;
    public $dateFrom;
    public $dateTo;
    public $selectedGroups = [1, 2, 3];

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

    public function render()
    {
        $this->saleDetails = SaleDetail::with(['sale.customer', 'item'])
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
        ->get();

        return view('livewire.live-sales-detail-report');
    }
}
