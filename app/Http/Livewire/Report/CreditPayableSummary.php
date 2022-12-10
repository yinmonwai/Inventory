<?php

namespace App\Http\Livewire\Report;

use App\Exports\PayableSummaryExport;
use App\Traits\WithPrinting;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

class CreditPayableSummary extends Component
{
    use WithPrinting;

    public $payables;
    public $date_from;
    public $date_to;

    public function export()
    {
        $total = 0;
        foreach ($this->payables as $payable) {
            $total += $payable['closing'];
        }

        $data['date_from'] = $this->date_from;
        $data['date_to'] = $this->date_to;
        $data['total'] = $total;
        $data['payables'] = $this->payables;

        $name = 'Payable-Summary-Report';
        $printOutTime = now()->format('Y_m_d_Hi');
        $name = "{$printOutTime}_$name.xlsx";

        return Excel::download(new PayableSummaryExport($data), $name);
    }

    public function print()
    {
        $total = 0;
        foreach ($this->payables as $payable) {
            $total += $payable['closing'];
        }
        $date = now()->format('Y-m-d');

        $data['fromDate'] = $this->date_from;
        $data['toDate'] = $this->date_to;
        $data['total'] = $total;
        $data['payables'] = $this->payables;

        return $this->printToPDF('pdf.credit-payable-summary-pdf', $data, $date, 'Payables-Summary', 'L');
    }

    public function mount()
    {
        $this->date_from = today()->subDay(1)->toDateString();
        $this->date_to = today()->toDateString();
    }

    public function render()
    {
        return view('livewire.report.credit-payable-summary', [
            'payables' => $this->payables = DB::select(
                "SELECT
					id,
					supplier_name,
					opening,
					credit_purchases,
					payment,
					opening + credit_purchases - payment as closing
					from
					(
						select
						id,
						supplier_name,
						opening_credit_amt + ifnull(
							(
							select
								sum(total - payment)
							from
								purchases
							where
								supplier_id = suppliers.id
								and payment_type_id = 2
								and purchase_date < '$this->date_from'
							),
							0
						) - ifnull(
							(
							select
								sum(amount)
							from
								purchase_credit_settles
							where
								supplier_id = suppliers.id
								and payment_date < '$this->date_from'
							),
							0
						) as opening,
						ifnull(
							(
							select
								sum(total - payment)
							from
								purchases
							where
								supplier_id = suppliers.id
								and payment_type_id = 2
								and purchase_date >= '$this->date_from'
								and purchase_date <= '$this->date_to'
							),
							0
						) as credit_purchases,
						ifnull(
							(
							select
								sum(amount)
							from
								purchase_credit_settles
							where
								supplier_id = suppliers.id
								and payment_date >= '$this->date_from'
								and payment_date <= '$this->date_to'
							),
							0
						) as payment
						from
						suppliers
					) x
				"
            )
        ]);
    }
}
