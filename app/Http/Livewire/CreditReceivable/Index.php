<?php

namespace App\Http\Livewire\CreditReceivable;

use App\Exports\SalesCreditSettleExport;
use App\Models\Customer;
use App\Models\SalesCreditSettle;
use App\Traits\WithPrinting;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

class Index extends Component
{
    use WithPrinting;

    public $scss;
    public $date_from;
    public $date_to;
    public $customerSearch = '';
    public $selectedCustomerId;
    public $customers;

    protected $listeners = ['reloadCreditReceivables' => '$refresh'];

    public function export()
    {
        $data['date_from'] = $this->date_from;
        $data['date_to'] = $this->date_to;
        $data['filter'] = $this->selectedCustomerId ? $this->customers->where('id', $this->selectedCustomerId)->first()->customer_name : null;
        $data['scss'] = $this->scss;

        $name = 'Sales-Credit-Settle';
        $printOutTime = now()->format('Y_m_d_Hi');
        $name = "{$printOutTime}_$name.xlsx";

        return Excel::download(new SalesCreditSettleExport($data), $name);
    }

    public function print()
    {
        $date = now()->format('Y-m-d');

        $data['fromDate'] = $this->date_from;
        $data['toDate'] = $this->date_to;
        $data['filter'] = $this->selectedCustomerId ? $this->customers->where('id', $this->selectedCustomerId)->first()->customer_name : null;
        $data['scss'] = $this->scss;

        return $this->printToPDF('pdf.sales-credit-settles-pdf', $data, $date, 'Sales-Credit-Settle-List', 'L');
    }

    public function mount()
    {
        $this->customers = Customer::all('id', 'customer_name');
        $this->date_from = today()->subDay(1)->toDateString();
        $this->date_to = today()->toDateString();
    }

    public function setFirstResult()
    {
        $customer = $this->customers->first();
        $this->customerSearch = $customer->customer_name;
        $this->selectedCustomerId = $customer->id;
    }

    public function setSupplier($id, $name)
    {
        $this->customerSearch = $name;
        $this->selectedCustomerId = $id;
    }

    public function render()
    {
        $this->customers = Customer::select('id', 'customer_name')
        ->when(strlen($this->customerSearch) > 2 ? $this->customerSearch : false, function ($query) {
            $query->where('customer_name', 'like', '%' . $this->customerSearch . '%');
        })
        ->orderBy('customer_name')
        ->get();

        return view('livewire.credit-receivable.index', [
            'scss' => $this->scss = SalesCreditSettle::with('customer')
            ->when($this->selectedCustomerId, function ($query) {
                $query->where('customer_id', $this->selectedCustomerId);
            })
            ->whereDate('payment_date', '>=', $this->date_from)
            ->whereDate('payment_date', '<=', $this->date_to)
            ->get()
        ]);
    }
}
