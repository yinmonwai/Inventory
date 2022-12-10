<?php

namespace App\Http\Livewire\Report;

use App\Exports\ReceivableSummaryExport;
use App\Traits\WithPrinting;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

class CreditReceivableSummary extends Component
{
    use WithPrinting;

    public $receivables;
    public $date_from;
    public $date_to;

    public function export()
    {
        $total = 0;
        foreach ($this->receivables as $rec) {
            $total += $rec['closing'];
        }

        $data['date_from'] = $this->date_from;
        $data['date_to'] = $this->date_to;
        $data['total'] = $total;
        $data['receivables'] = $this->receivables;

        $name = 'Receivable-Summary-Report';
        $printOutTime = now()->format('Y_m_d_Hi');
        $name = "{$printOutTime}_$name.xlsx";

        return Excel::download(new ReceivableSummaryExport($data), $name);
    }

    public function print()
    {
        $total = 0;
        foreach ($this->receivables as $rec) {
            $total += $rec['closing'];
        }
        $date = now()->format('Y-m-d');

        $data['fromDate'] = $this->date_from;
        $data['toDate'] = $this->date_to;
        $data['total'] = $total;
        $data['receivables'] = $this->receivables;

        return $this->printToPDF('pdf.credit-receivable-summary-pdf', $data, $date, 'Receivable-Summary', 'L');
    }

    public function mount()
    {
        $this->date_from = today()->subDay(1)->toDateString();
        $this->date_to = today()->toDateString();
    }

    public function render()
    {
        return view('livewire.report.credit-receivable-summary', [
            'receivables' => $this->receivables = DB::select(
                "SELECT
					id,
					customer_name,
					opening,
					credit_sales,
					payments,
					opening + credit_sales - payments as closing
				from
					(
					select
						id,
						customer_name,
						opening_credit_amt + ifnull(
						(
							select
							sum(total - payment)
							from
							sales
							where
							sales.customer_id = customers.id
							and payment_type_id = 2
							and sale_date < '$this->date_from'
						), 0) - ifnull(
						(
							select
							sum(amount)
							from
							sales_credit_settles
							where
							sales_credit_settles.customer_id = customers.id
							and payment_date < '$this->date_from'
						), 0) as opening,
						ifnull(
						(
							select
							sum(total - payment)
							from
							sales
							where
							sales.customer_id = customers.id
							and payment_type_id = 2
							and sale_date >= '$this->date_from'
							and sale_date <= '$this->date_to'
						), 0) as credit_sales,
						ifnull(
						(
							select
							sum(amount)
							from
							sales_credit_settles
							where
							customer_id = customers.id
							and payment_date >= '$this->date_from'
							and payment_date <= '$this->date_to'
						), 0) as payments
					from
						customers
					) x"
            )
        ]);
    }
}
