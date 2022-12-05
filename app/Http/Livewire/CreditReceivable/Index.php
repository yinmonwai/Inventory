<?php

namespace App\Http\Livewire\CreditReceivable;

use App\Models\Customer;
use App\Models\SalesCreditSettle;
use Livewire\Component;

class Index extends Component
{
    public $date_from;
    public $date_to;
    public $customerSearch = '';
    public $selectedCustomerId;
    public $customers;

    protected $listeners = ['reloadCreditReceivables' => '$refresh'];

    public function mount()
    {
        $this->customers = Customer::all('id', 'customer_name');
        $this->date_from = today()->subDay(1)->toDateString();
        $this->date_to = today()->toDateString();
    }

    public function setFirstResult()
    {
        $customer = $this->customers->first();
        $this->customerSearch = $customer->supplier_name;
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
            'scss' => SalesCreditSettle::with('customer')
            ->when($this->selectedCustomerId, function ($query) {
                $query->where('customer_id', $this->selectedCustomerId);
            })
            ->whereDate('payment_date', '>=', $this->date_from)
            ->whereDate('payment_date', '<=', $this->date_to)
            ->get()
        ]);
    }
}
