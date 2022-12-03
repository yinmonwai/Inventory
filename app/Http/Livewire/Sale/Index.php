<?php

namespace App\Http\Livewire\Sale;

use App\Exports\SalesListExport;
use App\Models\Sale;
use App\Traits\WithPrinting;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

class Index extends Component
{
    use AuthorizesRequests;
    use WithPrinting;

    public $search = '';
    public $fromDate;
    public $toDate;
    public $sales;

    protected $listeners = ['reloadSales' => '$refresh'];

    public function export()
    {
        $data['date_from'] = $this->fromDate;
        $data['date_to'] = $this->toDate;
        $data['sales'] = $this->sales;

        $name = 'Sales-List';
        $printOutTime = now()->format('Y_m_d_Hi');
        $name = "{$printOutTime}_$name.xlsx";

        return Excel::download(new SalesListExport($data), $name);
    }

    public function print()
    {
        $data = [];
        $data['date_from'] = $this->fromDate;
        $data['date_to'] = $this->toDate;
        $data['sales'] = $this->sales;

        return $this->printToPDF('pdf.sales-list-pdf', $data, today()->toDateString(), "Sales-List", 'L');
    }

    public function printInvoice(Sale $sale)
    {
        $data = [];
        $data['invoice_no'] = $sale->invoice_no;
        $data['customer_name'] = $sale->customer_id ? $sale->customer->customer_name : null;
        $data['date'] = $sale->sale_date;
        $data['sub_total'] = $sale->sub_total;
        $data['discount_amount'] = $sale->discount_amount;
        $data['tax_amount'] = $sale->tax_amount;
        $data['total'] = $sale->total;
        $data['payment'] = $sale->payment;
        $data['balance'] = $sale->total - $sale->payment;
        $data['saleDetails'] = $sale->saleDetails;

        return $this->printToPDF('pdf.index-sale-invoice-pdf', $data, today()->toDateString(), "Invoice_{$sale->invoice_no}", 'P', $this->getPrintSize(), $this->getMarginX());
    }

    public function mount()
    {
        $this->authorize('viewAny', Sale::class);
        $this->fromDate = today()->toDateString();
        $this->toDate = today()->toDateString();
    }

    public function render()
    {
        $this->sales = Sale::with('customer')->when(strlen($this->search) > 1 ? $this->search : false, function ($query) {
            $query->where(function ($query) {
                $query->where('invoice_no', 'like', '%' . $this->search . '%')
                ->orWhereHas('customer', function ($query) {
                    $query->where('customer_name', 'like', '%'.$this->search . '%');
                });
            });
        })
        ->whereDate('sale_date', '>=', $this->fromDate)
        ->whereDate('sale_date', '<=', $this->toDate)
        ->get();
        return view('livewire.sale.index');
    }
}
