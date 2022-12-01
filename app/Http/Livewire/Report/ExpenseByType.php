<?php

namespace App\Http\Livewire\Report;

use App\Exports\ExpenseByTypeExport;
use App\Models\Expense;
use App\Traits\WithPrinting;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

class ExpenseByType extends Component
{
    use AuthorizesRequests;
    use WithPrinting;

    public $fromDate;
    public $toDate;

    public function export()
    {
        $data['date_from'] = $this->fromDate;
        $data['date_to'] = $this->toDate;
        $data['expenseGroup'] = Expense::with('expenseType:id,expense_type_name')
        ->select('*', DB::raw('price * qty as amount'))
        ->whereDate('expense_date', '>=', $this->fromDate)
        ->whereDate('expense_date', '<=', $this->toDate)
        ->get()
        ->groupBy(function ($expense) {
            return $expense->expenseType->expense_type_name;
        });

        $name = 'Expense-By-Type-Report';
        $printOutTime = now()->format('Y_m_d_Hi');
        $name = "{$printOutTime}_$name.xlsx";

        return Excel::download(new ExpenseByTypeExport($data), $name);
    }

    public function print()
    {
        $date = now()->format('Y-m-d');

        $data['fromDate'] = $this->fromDate;
        $data['toDate'] = $this->toDate;

        $data['expenseGroup'] = Expense::with('expenseType:id,expense_type_name')
        ->select('*', DB::raw('price * qty as amount'))
        ->whereDate('expense_date', '>=', $this->fromDate)
        ->whereDate('expense_date', '<=', $this->toDate)
        ->get()
        ->groupBy(function ($expense) {
            return $expense->expenseType->expense_type_name;
        });

        return $this->printToPDF('pdf.expense-by-type-pdf', $data, $date, 'Expense-By-Type', 'L');
    }

    public function mount()
    {
        $this->authorize('view reports');
        $this->toDate = today()->toDateString();
        $this->fromDate = today()->subWeek()->toDateString();
    }

    public function render()
    {
        return view('livewire.report.expense-by-type', [
            'expenseGroup' => Expense::with('expenseType:id,expense_type_name')
            ->select('*', DB::raw('price * qty as amount'))
            ->whereDate('expense_date', '>=', $this->fromDate)
            ->whereDate('expense_date', '<=', $this->toDate)
            ->get()
            ->groupBy(function ($expense) {
                return $expense->expenseType->expense_type_name;
            })
        ]);
    }
}
