<?php

namespace App\Http\Livewire\StockOut;

use App\Models\StockOut;
use App\Models\StockoutType;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class Index extends Component
{
    use AuthorizesRequests;

    public $toDate;
    public $fromDate;
    public $stockOutTypes;
    public $selectedStockOutTypeId;

    protected $listeners = [
        'stockoutCreated' => '$refresh',
        'stockoutUpdated' => '$refresh',
        'stockoutDeleted' => '$refresh',
    ];

    public function mount()
    {
        $this->authorize('viewAny', StockOut::class);

        $this->stockOutTypes = StockOutType::all('id', 'stockout_type_name');
        $this->toDate = today()->toDateString();
        $this->fromDate = today()->subWeek()->toDateString();
    }

    public function render()
    {
        return view('livewire.stock-out.index', [
            'stockouts' => StockOut::with(['item', 'stockOutType'])
            ->when($this->selectedStockOutTypeId, function ($query) {
                $query->where('stockout_type_name', $this->selectedStockOutTypeId);
            })
            ->whereDate('stock_out_date', '>=', $this->fromDate)
            ->whereDate('stock_out_date', '<=', $this->toDate)
            ->get()
        ]);
    }
}
