<?php

namespace App\Http\Livewire\Report;

use Illuminate\Support\Facades\DB;
use Livewire\Component;

class CreditPayableSummary extends Component
{
    public $date_from;
    public $date_to;

    public function mount()
    {
        $this->date_from = today()->subDay(1)->toDateString();
        $this->date_to = today()->toDateString();
    }

    public function render()
    {
        return view('livewire.report.credit-payable-summary', [
            'payables' => DB::select(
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
						) payment
						from
						suppliers
					) x
				"
            )
        ]);
    }
}
