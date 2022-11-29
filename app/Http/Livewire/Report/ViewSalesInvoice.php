<?php

namespace App\Http\Livewire\Report;

use App\Models\Customer;
use App\Models\Inhouse;
use App\Models\PaymentType;
use App\Models\Sale;
use App\Models\ViewInformationInvoice;
use App\Traits\WithPrinting;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Component;

class ViewSalesInvoice extends Component
{
    use WithPrinting;

    public $customers;
    public $paymentTypes;
    public $saleDetails = [];

    // Sales Table Fill
    public $sale;
    public $sale_id;
    public $store_id;
    public $sale_date;
    public $invoice_no;
    public $customer_id;
    public $due_date;
    public $is_paid;
    public $payment_date;
    public $payment_type_id;
    public $sub_total = 0;
    public $discount_amount = 0;
    public $tax = 5;
    public $tax_amount = 0;
    public $total = 0;
    public $payment = 0;
    public $created_user_id;
    public $updated_user_id;

    // Customer fills
    public $customer_name;
    public $credit_day;
    public $credit_amt = 0;
    public $current_credit_amt = 0;

    // States
    public $showViewInvoiceModal = false;

    protected $listeners = ['showInvoice'];

    public function print()
    {
        $data = [];
        $data['invoice_no'] = $this->invoice_no;
        $data['customer_name'] = $this->customer_name;
        $data['date'] = $this->sale_date;
        $data['sub_total'] = $this->sub_total;
        $data['discount_amount'] = ($this->discount_amount + $this->saleDetailTotalDiscount()) * -1;
        $data['tax_amount'] = $this->tax_amount;
        $data['total'] = $this->total;
        $data['payment'] = $this->payment;
        $data['balance'] = $this->total - $this->payment;
        $data['saleDetails'] = $this->saleDetails;

        return $this->printToPDF('pdf.sale-invoice-pdf', $data, today()->toDateString(), "Invoice_{$this->invoice_no}", 'P', 'A5');
    }



    public function showInvoice(Sale $sale)
    {
        $this->sale = $sale;
        $this->loadComponentData($sale);

        $this->showViewInvoiceModal = true;
    }

    public function render()
    {
        if ($this->showViewInvoiceModal) {
            $this->customers = Customer::select('id', 'customer_name')->orderBy('customer_name')->get();
            $this->paymentTypes = PaymentType::all('id', 'payment_type_name');
        }

        return view('livewire.report.view-sales-invoice');
    }

    protected function loadComponentData($sale)
    {
        $this->fill($sale);
        $this->sale_id = $sale->id;
        $this->loadSaleDetails($sale);
        if ($sale->customer_id) {
            $this->fill(Customer::find($sale->customer_id));
        }
    }

    protected function loadSaleDetails($sale)
    {
        $this->saleDetails = [];
        $saleDetails = $sale->saleDetails->load('item:id,item_name,item_code,unit');
        foreach ($saleDetails as $detail) {
            array_push($this->saleDetails, [
                'sale_detail_id' => $detail->id,
                'item_id' => $detail->item_id,
                'item_code' => $detail->item->item_code,
                'item_name' => $detail->item->item_name,
                'unit' => $detail->item->unit,
                'price' => $detail->price,
                'qty' => $detail->qty,
                'discount_amount' => $detail->discount_amount,
                'original_qty' => $detail->qty,
            ]);
        }
    }

    protected function saleDetailTotalDiscount()
    {
        $td = 0;
        foreach ($this->saleDetails as $detail) {
            $td += $detail['discount_amount'];
        }
        return $td * -1;
    }
}
