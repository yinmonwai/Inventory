<?php

namespace App\Http\Livewire\StockOut;

use App\Exports\StockoutsExport;
use App\Models\StockOut;
use App\Models\StockoutType;
use App\Traits\WithPrinting;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

class Index extends Component
{
    use WithPrinting;
    use AuthorizesRequests;

    public $toDate;
    public $fromDate;
    public $stockOutTypes;
    public $selectedStockOutTypeId;
    public $stockouts;

    protected $listeners = [
        'stockoutCreated' => '$refresh',
        'stockoutUpdated' => '$refresh',
        'stockoutDeleted' => '$refresh',
    ];

    public function export()
    {
        $data = [
            'date_from' => $this->fromDate,
            'date_to' => $this->toDate,
            'selected_type' => $this->selectedStockOutTypeId
                            ? $this->stockOutTypes->where('id', $this->selectedStockOutTypeId)->first()->stockout_type_name
                            : null,
            'stockouts' => $this->stockouts,
        ];

        $printOutTime = now()->format('Y_m_d_Hi');

        return Excel::download(new StockoutsExport($data, now()->format('Y-m-d')), "{$printOutTime}_Stockouts.xlsx");
    }

    public function print()
    {
        $date = now()->format('Y-m-d');
        $data = [
            'fromDate' => $this->fromDate,
            'toDate' => $this->toDate,
            'selected_type' => $this->selectedStockOutTypeId
                            ? $this->stockOutTypes->where('id', $this->selectedStockOutTypeId)->first()->stockout_type_name
                            : null,
            'stockouts' => $this->stockouts,
        ];

        return $this->printToPDF('pdf.stockouts-list-pdf', $data, $date, 'Stockouts-List', 'L');
    }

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
            'stockouts' => $this->stockouts = StockOut::with(['item', 'stockOutType'])
            ->when($this->selectedStockOutTypeId, function ($query) {
                $query->where('stockout_type_id', $this->selectedStockOutTypeId);
            })
            ->whereDate('stock_out_date', '>=', $this->fromDate)
            ->whereDate('stock_out_date', '<=', $this->toDate)
            ->get()
        ]);
    }
}
