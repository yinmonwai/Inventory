<?php

namespace App\Http\Livewire\Report;

use App\Exports\ProfitSummaryExport;
use App\Traits\WithPrinting;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

class ProfitSummary extends Component
{
    use AuthorizesRequests;
    use WithPrinting;

    public $expenses;
    public $incomes;
    public $fromDate;
    public $toDate;

    public function export()
    {
        $total_income = 0;
        foreach ($this->incomes as $income) {
            $total_income += $income->amount;
        }

        $total_expense = 0;
        foreach ($this->expenses as $expense) {
            $total_expense += $expense->amount;
        }

        $range = 0;
        if (count($this->incomes) > count($this->expenses)) {
            $range = count($this->incomes);
        } else {
            $range = count($this->expenses);
        }

        $data = [
            'date_from' => $this->fromDate,
            'date_to' => $this->toDate,
            'range' => $range,
            'expenses' => $this->expenses,
            'incomes' => $this->incomes,
            'total_income' => $total_income,
            'total_expense' => $total_expense,
            'profit' => $total_income - $total_expense,
        ];

        $name = 'Profit-Summary-Report';
        $printOutTime = now()->format('Y_m_d_Hi');
        $name = "{$printOutTime}_$name.xlsx";

        return Excel::download(new ProfitSummaryExport($data), $name);
    }

    public function print()
    {
        $date = now()->format('Y-m-d');
        $total_income = 0;
        foreach ($this->incomes as $income) {
            $total_income += $income->amount;
        }

        $total_expense = 0;
        foreach ($this->expenses as $expense) {
            $total_expense += $expense->amount;
        }

        $range = 0;
        if (count($this->incomes) > count($this->expenses)) {
            $range = count($this->incomes);
        } else {
            $range = count($this->expenses);
        }

        $data = [
            'fromDate' => $this->fromDate,
            'toDate' => $this->toDate,
            'range' => $range,
            'expenses' => $this->expenses,
            'incomes' => $this->incomes,
            'total_income' => $total_income,
            'total_expense' => $total_expense,
            'profit' => $total_income - $total_expense,
        ];

        return $this->printToPDF('pdf.profit-summary-pdf', $data, $date, 'Profit-Summary', 'P');
    }

    public function hydrate()
    {
        $this->loadIncomes();
        $this->loadExpenses();
    }

    public function mount()
    {
        // $this->authorize('view reports');

        $this->toDate = today()->toDateString();
        $this->fromDate = today()->subWeek()->toDateString();
    }

    public function render()
    {
        $this->loadIncomes();
        $this->loadExpenses();
        return view('livewire.report.profit-summary');
    }

    protected function loadIncomes()
    {
        $this->incomes = DB::select(
            "SELECT
			income,
			sum(amount) as amount
			from
			(
				select
					sale_date,
					'Items Sale' as income,
					sum(total) as amount
				from sales
				group by sale_date

				union

				select
					s.sale_date,
					'Items Cost (-)' as income,
					sum(((sd.purchase_price * sd.qty) * -1)) as amount
				from sales s
				left join sale_details sd on sd.sale_id = s.id
				group by s.sale_date
			) x
			where sale_date >= '$this->fromDate' and sale_date <= '$this->toDate'
			group by income
		"
        );
    }

    protected function loadExpenses()
    {
        $this->expenses = DB::select(
            "SELECT
			expense,
			sum(amount) as amount
			from
			(
				select
					e.expense_date as expense_date,
					et.expense_type_name as expense,
					e.price * e.qty as amount
				from
				expenses e
				left join expense_types et on et.id = e.expense_type_id

				union

				select
					so.stock_out_date as expense_date,
					st.stockout_type_name as expense,
					so.price * so.qty as amount
				from stock_outs so
				left join stockout_types st on st.id = so.stockout_type_id
			) x
			where
			x.expense_date >= '$this->fromDate' and x.expense_date <= '$this->toDate'
			group by expense
		"
        );
    }
}
