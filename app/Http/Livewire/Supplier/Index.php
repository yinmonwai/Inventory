<?php

namespace App\Http\Livewire\Supplier;

use App\Exports\SuppliersExport;
use App\Models\Supplier;
use App\Traits\WithPrinting;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

class Index extends Component
{
    use WithPrinting;
    use AuthorizesRequests;

    public $search = '';
    public $suppliers;

    protected $listeners = [
        'supplierCreated' => '$refresh',
        'supplierUpdated' => '$refresh',
        'supplierDeleted' => '$refresh',
    ];

    public function export()
    {
        $data = ['suppliers' => $this->suppliers];
        $printOutTime = now()->format('Y_m_d_Hi');

        return Excel::download(new SuppliersExport($data, now()->format('Y-m-d')), "{$printOutTime}_Suppliers.xlsx");
    }

    public function print()
    {
        $data = ['suppliers' => $this->suppliers];

        return $this->printToPDF('pdf.suppliers-pdf', $data, today()->toDateString(), "Suppliers", 'L');
    }

    public function mount()
    {
        $this->authorize('viewAny', Supplier::class);
    }

    public function render()
    {
        return view('livewire.supplier.index', [
            'suppliers' => $this->suppliers = Supplier::when(strlen($this->search) > 1 ? $this->search : false, function ($query) {
                $query->where('supplier_name', 'like', '%'.$this->search.'%');
            })
            ->get()
        ]);
    }
}
