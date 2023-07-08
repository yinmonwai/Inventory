<?php

namespace App\Http\Livewire\Expense;

use App\Exports\ExpensesExport;
use App\Models\Expense;
use App\Models\ExpenseType;
use App\Traits\WithPrinting;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

class Index extends Component
{
    use AuthorizesRequests;
    use WithPrinting;

    public $expenses;
    public $expenseTypes;
    public $selectedExpenseTypeId;
    public $fromDate;
    public $toDate;

    public $selectedExpenseTypeName;

    protected $listeners = [
        'reloadExpenses' => '$refresh',
    ];

    public function export()
    {
        $data = [
            'date_from' => $this->fromDate,
            'date_to' => $this->toDate,
            'selected_type' => $this->selectedExpenseTypeName ? $this->selectedExpenseTypeName : null,
            'expenses' => $this->expenses,
        ];

        $printOutTime = now()->format('Y_m_d_Hi');

        return Excel::download(new ExpensesExport($data, now()->format('Y-m-d')), "{$printOutTime}_Expenses.xlsx");
    }

    public function print()
    {
        $date = now()->format('Y-m-d');
        $data = [
            'fromDate' => $this->fromDate,
            'toDate' => $this->toDate,
            'selected_type' => $this->selectedExpenseTypeName ? $this->selectedExpenseTypeName : null,
            'expenses' => $this->expenses,
        ];

        return $this->printToPDF('pdf.expenses-list-pdf', $data, $date, 'Expenses-List', 'L');
    }

    public function updatedSelectedExpenseTypeId()
    {
        $this->selectedExpenseTypeName = $this->expenseTypes->where('id', $this->selectedExpenseTypeId)->first()?->expense_type_name;
    }

    public function mount()
    {
        $this->authorize('viewAny', Expense::class);

        $this->toDate = today()->toDateString();
        $this->fromDate = today()->subWeek()->toDateString();
        $this->expenseTypes = ExpenseType::all('id', 'expense_type_name');
    }

    public function render()
    {
        $this->expenses = Expense::with('expenseType')
        ->when($this->selectedExpenseTypeId, function ($query) {
            $query->where('expense_type_id', $this->selectedExpenseTypeId);
        })
        ->whereDate('expense_date', '>=', $this->fromDate)
        ->whereDate('expense_date', '<=', $this->toDate)
        ->get();

        return view('livewire.expense.index');
    }
}
