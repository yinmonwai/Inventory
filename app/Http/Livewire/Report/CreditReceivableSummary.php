<?php

namespace App\Http\Livewire\Report;

use Illuminate\Support\Facades\DB;
use Livewire\Component;

class CreditReceivableSummary extends Component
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
        return view('livewire.report.credit-receivable-summary', [
            'receivables' => DB::select(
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
