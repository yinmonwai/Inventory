<?php

namespace App\Http\Livewire\Supplier;

use App\Models\Supplier;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class Index extends Component
{
    use AuthorizesRequests;

    public $search = '';

    protected $listeners = [
        'supplierCreated' => '$refresh',
        'supplierUpdated' => '$refresh',
        'supplierDeleted' => '$refresh',
    ];

    public function mount()
    {
        $this->authorize('viewAny', Supplier::class);
    }

    public function render()
    {
        return view('livewire.supplier.index', [
            'suppliers' => Supplier::when(strlen($this->search) > 1 ? $this->search : false, function ($query) {
                $query->where('supplier_name', 'like', '%'.$this->search.'%');
            })
            ->get()
        ]);
    }
}
