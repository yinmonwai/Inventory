<?php

namespace App\Http\Livewire\Expense;

use App\Models\Expense;
use App\Models\ExpenseType;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class Create extends Component
{
    use AuthorizesRequests;

    public $expense_date;
    public $expense_type_id;
    public $description;
    public $price;
    public $qty;
    public $amount = 0;
    public $created_user_id;

    public $expenseTypes;

    public $showExpenseCreateForm = false;

    protected $listeners = [
        'createExpense',
        'expenseTypeCreated' => '$refresh',
    ];

    protected $rules = [
        'expense_date' => 'required|date',
        'expense_type_id' => 'required|integer',
        'description' => 'nullable|string',
        'price' => 'required|numeric|between:0,999999999.99',
        'qty' => 'required|numeric',
        'created_user_id' => 'required|integer',
    ];

    public function create()
    {
        $this->created_user_id = auth()->id();

        $validated = $this->validate();

        Expense::create($validated);

        $this->emit('reloadExpenses');
        $this->showExpenseCreateForm = false;
    }

    public function createExpense()
    {
        // $this->authorize('create', Expense::class);

        $this->resetValidation();
        $this->reset();

        $this->expense_date = today()->toDateString();
        $this->expenseTypes = ExpenseType::all('id', 'expense_type_name');
        $this->expense_type_id = $this->expenseTypes->first()->id;

        $this->showExpenseCreateForm = true;
    }

    public function render()
    {
        return view('livewire.expense.create');
    }
}
