<?php

namespace App\Http\Livewire\Report;

use App\Exports\SalesSummaryExport;
use App\Models\Customer;
use App\Models\Sale;
use App\Traits\WithPrinting;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

class SalesSummary extends Component
{
    use AuthorizesRequests;
    use WithPrinting;

    public $dateFrom;
    public $dateTo;
    public $salesSummary;

    public $customers;
    public $customerSearch = '';
    public $selectedCustomerId;

    public $overDueOnly = false;

    public function export()
    {
        $data['date_from'] = $this->dateFrom;
        $data['date_to'] = $this->dateTo;
        $data['filters'] = empty($this->customerSearch) ? 'All Customers' : $this->customerSearch;
        $data['overDueOnly'] = $this->overDueOnly;
        $data['salesSummary'] = $this->salesSummary;

        $name = 'Sales-Summary-Report';
        $printOutTime = now()->format('Y_m_d_Hi');
        $name = "{$printOutTime}_$name.xlsx";

        return Excel::download(new SalesSummaryExport($data), $name);
    }

    public function print()
    {
        $data['date_from'] = $this->dateFrom;
        $data['date_to'] = $this->dateTo;
        $data['filters'] = empty($this->customerSearch) ? 'All Customers' : $this->customerSearch;
        $data['overDueOnly'] = $this->overDueOnly;
        $data['salesSummary'] = $this->salesSummary;
        return $this->printToPDF('pdf.sales-summary-pdf', $data, today()->toDateString(), "Sales-Summary", 'L');
    }

    public function mount()
    {
        $this->authorize('view reports');
        $this->dateFrom = today()->subDay()->toDateString();
        $this->dateTo = today()->toDateString();
    }

    public function setFirstResult()
    {
        $customer = $this->customers->first();
        $this->customerSearch = $customer->customer_name;
        $this->selectedCustomerId = $customer->id;
    }

    public function setCustomer($id, $name)
    {
        $this->customerSearch = $name;
        $this->selectedCustomerId = $id;
    }

    public function render()
    {
        $this->salesSummary = Sale::with(['saleDetails.item', 'customer', 'paymentType'])
        ->when($this->selectedCustomerId, function ($query) {
            $query->where('customer_id', $this->selectedCustomerId);
        })
        ->when($this->overDueOnly, function ($query) {
            $query->whereDate('due_date', '<', today()->toDateString());
        })
        ->whereDate('sale_date', '>=', $this->dateFrom)
        ->whereDate('sale_date', '<=', $this->dateTo)
        ->get();

        $this->customers = Customer::select('id', 'customer_name')
        ->when(strlen($this->customerSearch) > 2 ? $this->customerSearch : false, function ($query) {
            $query->where('customer_name', 'like', '%' . $this->customerSearch . '%');
        })
        ->orderBy('customer_name')
        ->get();

        return view('livewire.report.sales-summary');
    }
}
