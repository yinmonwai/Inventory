<?php

namespace App\Http\Livewire\Report;

use App\Exports\ExpenseSummaryExport;
use App\Models\ExpenseType;
use App\Traits\WithPrinting;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

class ExpenseSummary extends Component
{
    use AuthorizesRequests;
    use WithPrinting;

    public $expenseTypes;
    public $fromDate;
    public $toDate;

    public function export()
    {
        $total = 0;
        foreach ($this->expenseTypes as $index => $type) {
            $total += $type->expenses->sum('amount');
        }
        $data['date_from'] = $this->fromDate;
        $data['date_to'] = $this->toDate;
        $data['total'] = $total;
        $data['expenseTypes'] = $this->expenseTypes;

        $name = 'Expense-Summary-Report';
        $printOutTime = now()->format('Y_m_d_Hi');
        $name = "{$printOutTime}_$name.xlsx";

        return Excel::download(new ExpenseSummaryExport($data), $name);
    }

    public function print()
    {
        $date = now()->format('Y-m-d');
        $total = 0;
        foreach ($this->expenseTypes as $index => $type) {
            $total += $type->expenses->sum('amount');
        }
        $data = [
            'fromDate' => $this->fromDate,
            'toDate' => $this->toDate,
            'total' => $total,
            'expenseTypes' => $this->expenseTypes,
        ];

        return $this->printToPDF('pdf.expense-summary-pdf', $data, $date, 'Expense-Summary', 'P');
    }

    public function hydrate()
    {
        $this->loadSummary();
    }

    public function mount()
    {
        $this->authorize('view reports');
        $this->toDate = today()->toDateString();
        $this->fromDate = today()->subWeek()->toDateString();
    }

    public function render()
    {
        $this->loadSummary();
        return view('livewire.report.expense-summary');
    }

    protected function loadSummary()
    {
        $this->expenseTypes = ExpenseType::with(['expenses' => function ($query) {
            $query->select('id', 'expense_type_id', 'price', 'qty', DB::raw('price * qty as amount'))
            ->whereDate('expense_date', '>=', $this->fromDate)
            ->whereDate('expense_date', '<=', $this->toDate);
        }])
        ->get();
    }
}
