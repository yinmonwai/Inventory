<?php

namespace App\Http\Livewire\Report;

use App\Exports\ExpenseDetailExport;
use App\Models\Expense;
use App\Models\ExpenseType;
use App\Traits\WithPrinting;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

class ExpenseDetail extends Component
{
    use AuthorizesRequests;
    use WithPrinting;

    public $fromDate;
    public $toDate;
    public $expenses;
    public $selectedExpenseTypeId;
    public $expenseTypes;

    public function export()
    {
        $data['date_from'] = $this->fromDate;
        $data['date_to'] = $this->toDate;
        $data['resultFilter'] = $this->selectedExpenseTypeId
                                ? $this->expenseTypes->where('id', $this->selectedExpenseTypeId)->first()->expense_type_name
                                : 'All Expense Type';
        $data['expenses'] = $this->expenses;

        $name = 'Expense-Detail-Report';
        $printOutTime = now()->format('Y_m_d_Hi');
        $name = "{$printOutTime}_$name.xlsx";

        return Excel::download(new ExpenseDetailExport($data), $name);
    }

    public function print()
    {
        $date = now()->format('Y-m-d');

        $data['fromDate'] = $this->fromDate;
        $data['toDate'] = $this->toDate;
        $data['resultFilter'] = $this->selectedExpenseTypeId
                                ? $this->expenseTypes->where('id', $this->selectedExpenseTypeId)->first()->expense_type_name
                                : 'All Expense Type';
        $data['expenses'] = $this->expenses;

        return $this->printToPDF('pdf.expense-detail-pdf', $data, $date, 'Expense-Detail', 'L');
    }

    public function mount()
    {
        $this->authorize('view reports');
        $this->toDate = today()->toDateString();
        $this->fromDate = today()->subWeek()->toDateString();
        $this->expenseTypes = ExpenseType::all('id', 'expense_type_name');
    }

    public function render()
    {
        $this->loadExpenseDetails();
        return view('livewire.report.expense-detail');
    }

    protected function loadExpenseDetails()
    {
        $this->expenses = Expense::with('expenseType')
        ->select('*', DB::raw('price * qty as amount'))
        ->whereDate('expense_date', '>=', $this->fromDate)
        ->whereDate('expense_date', '>=', $this->toDate)
        ->when($this->selectedExpenseTypeId, function ($query) {
            $query->where('expense_type_id', $this->selectedExpenseTypeId);
        })->get();
    }
}
