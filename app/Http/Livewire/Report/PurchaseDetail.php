<?php

namespace App\Http\Livewire\Report;

use App\Exports\PurchaseDetailExport;
use App\Models\PurchaseDetail as ModelsPurchaseDetail;
use App\Traits\WithPrinting;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

class PurchaseDetail extends Component
{
    use AuthorizesRequests;
    use WithPrinting;

    public $purchaseDetails;
    public $dateFrom;
    public $dateTo;
    public $search = '';

    public function export()
    {
        $data['date_from'] = $this->dateFrom;
        $data['date_to'] = $this->dateTo;
        $data['purchaseDetails'] = $this->purchaseDetails;

        $name = 'Expense-Detail-Report';
        $printOutTime = now()->format('Y_m_d_Hi');
        $name = "{$printOutTime}_$name.xlsx";

        return Excel::download(new PurchaseDetailExport($data), $name);
    }

    public function print()
    {
        $data['date_from'] = $this->dateFrom;
        $data['date_to'] = $this->dateTo;
        $data['purchaseDetails'] = $this->purchaseDetails;
        return $this->printToPDF('pdf.purchase-detail-pdf', $data, today()->toDateString(), "Purchase-Detail", 'L');
    }

    public function mount()
    {
        $this->authorize('view reports');
        $this->dateFrom = today()->subDay()->toDateString();
        $this->dateTo = today()->toDateString();
    }

    public function render()
    {
        $this->purchaseDetails = ModelsPurchaseDetail::with('item', 'purchase')
        ->whereHas('purchase', function ($query) {
            $query->whereDate('created_at', '>=', $this->dateFrom)
            ->whereDate('created_at', '<=', $this->dateTo);
        })
        ->when(strlen($this->search) > 0, function ($query) {
            $query->whereHas('item', function ($query) {
                $query->where('item_code', 'like', $this->search . '%')
                ->orWhere('item_name', 'like', '%' . $this->search . '%');
            });
        })
       ->get();

        return view('livewire.report.purchase-detail');
    }
}
