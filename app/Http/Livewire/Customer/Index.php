<?php

namespace App\Http\Livewire\Customer;

use App\Exports\CustomersExport;
use App\Models\Customer;
use App\Traits\WithPrinting;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

class Index extends Component
{
    use AuthorizesRequests;
    use WithPrinting;
    public $search = '';

    public $customers;

    protected $listeners = [
        'customerCreated' => '$refresh',
        'customerUpdated' => '$refresh',
        'customerDeleted' => '$refresh',
    ];

    public function export()
    {
        $data = ['customers' => $this->customers];
        $printOutTime = now()->format('Y_m_d_Hi');

        return Excel::download(new CustomersExport($data, now()->format('Y-m-d')), "{$printOutTime}_Customers.xlsx");
    }

    public function print()
    {
        $data = ['customers' => $this->customers];

        return $this->printToPDF('pdf.customers-pdf', $data, today()->toDateString(), "Customers", 'L');
    }

    public function mount()
    {
        $this->authorize('viewAny', Customer::class);
    }

    public function render()
    {
        return view('livewire.customer.index', [
            'customers' => $this->customers = Customer::when(strlen($this->search) >= 2 ? $this->search : false, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('customer_name', 'like', '%' . $search . '%')
                        ->orWhere('phone', 'like', '%' . $search . '%');
                });
            })
                ->orderBy('customer_name')
                ->get()
        ]);
    }
}
