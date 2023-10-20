<?php


namespace App\Http\Livewire\Sale;

use App\Models\CashBank;
use App\Models\Customer;
use App\Models\Item;
use App\Models\PaymentType;
use App\Models\Sale;
use App\Traits\WithInvoicing;
use App\Traits\WithPrinting;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Create extends Component
{
    use AuthorizesRequests;
    use WithInvoicing;
    use WithPrinting;

    public $customers;
    public $paymentTypes;
    public $itemSearch = '';
    // public $items;
    public $saleDetails = [];

	public $rowId = 1;

    // Sales Table Fill
    public $sale_id;
    public $store_id;
    public $sale_date;
    public $invoice_no;
    public $customer_id = 1;
    public $due_date;
    public $is_paid;
    public $payment_date;
    public $payment_type_id;
    public $sub_total = 0;
    public $discount = 0;
    public $discount_amount = 0;
    public $tax = 0;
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

    public $editingIndex = 0;
    public $editingKey;

    public $isDirty = false;
    public $transactionCompleted = false;

    public $creditAmountWarning;

    protected $rules = [
        'saleDetails.*.item_code' => 'required|string',
        'saleDetails.*.purchase_price' => 'required|numeric|between:0,999999999.99',
        'saleDetails.*.original_price' => 'required|numeric|between:0,999999999.99',
        'saleDetails.*.price' => 'required|numeric|between:0,999999999.99',
        'saleDetails.*.qty' => 'required|integer',
        'saleDetails.*.discount_amount' => 'required|numeric',
    ];

    public function redirectToHome()
    {
        return redirect()->route('home');
    }

    public function print()
    {
        $da = $this->saleDetailTotalDiscount();
        $data = [];
        $data['invoice_no'] = $this->invoice_no;
        $data['customer_name'] = $this->customer_name;
        $data['date'] = $this->sale_date;
        $data['sub_total'] = $this->sub_total;
        $data['discount_amount'] = $this->discount_amount + $da;
        $data['tax_amount'] = $this->tax_amount;
        $data['total'] = $this->total;
        $data['payment'] = $this->payment;
        $data['balance'] = $this->total - $this->payment;
        $data['saleDetails'] = $this->saleDetails;

        return $this->printToPDF('pdf.sale-invoice-pdf', $data, today()->toDateString(), "Invoice_{$this->invoice_no}", 'P', $this->getPrintSize(), $this->getMarginX());
    }

    public function save()
    {
        if (! $this->isDirty) {
            return $this->creditAmountWarning = 'Error in Transaction.';
        }

        if (empty($this->saleDetails)) {
            return $this->creditAmountWarning = 'Error in Transaction. Items are empty.';
        }

        $this->removeEmptySaleDetails();

        $this->checkPaymentTypeAndUpdateIsPaid();

        $this->validate();

        $validatedSale = $this->validateSale();

        return DB::transaction(function () use ($validatedSale) {
            $sale = Sale::create($validatedSale);

            foreach ($this->saleDetails as $detail) {
                $sale->saleDetails()->create([
                    'item_id' => $detail['item_id'],
                    'purchase_price' => $detail['purchase_price'],
                    'original_price' => $detail['original_price'],
                    'price' => $detail['price'],
                    'qty' => $detail['qty'],
                    'discount_amount' => $detail['discount_amount'],
                ]);

                Item::find($detail['item_id'])->decrement('current_qty', $detail['qty']);
            }

            if ($this->payment_type_id == 2) {
                Customer::find($validatedSale['customer_id'])->increment('current_credit_amt', $validatedSale['total'] - $validatedSale['payment']);
            }

            $this->resetExcept([ 'sale_id', 'customers', 'paymentTypes', 'saleDetails']);
            $this->loadComponentData($sale);
            $this->transactionCompleted = true;
            return $this->print();
        });
    }


    // public function updatedPayment($value)
    // {
    //     if ($value < 0 || $value > $this->total) {
    //         $this->payment = $this->total;
    //     } else {
    //         $this->payment = $value;
    //     }
    // }

    public function updatedSaleDate()
    {
        if ($this->credit_day) {
            $this->due_date = Carbon::parse($this->sale_date)->addDays($this->credit_day);
        }
    }

    public function updatedTax()
    {
        $this->updateAmountAndTotal();
    }

    public function updatedDiscountAmount()
    {
        $this->updateAmountAndTotal();
    }

    public function updatedPaymentTypeId()
    {
        if ($this->payment_type_id == 2) {
            $this->reset('payment');
        }
        $this->updateAmountAndTotal();
    }

    public function updatedCustomerId()
    {
        $customer = Customer::find($this->customer_id);
        if ($customer) {
            $this->fill($customer);
            $this->due_date = Carbon::parse($this->sale_date)->addDays($this->credit_day);
            $this->checkAndNotifyOnCustomerCredit();
        } else {
            $this->reset(['credit_day', 'credit_amt', 'current_credit_amt', 'due_date', 'customer_id', 'creditAmountWarning']);
        }
    }

    public function updatedSaleDetails($val, $key)
    {
        $exploded = explode('.', $key);
        $this->editingIndex = $exploded[0];
        $this->editingKey = $exploded[1];

        if ($this->editingKey === 'item_code') {
            $this->itemSearch = $val;
        }

        if ($this->editingKey === 'price') {
            if (empty($val) || !is_numeric($val)) {
                $this->saleDetails[$this->editingIndex]['price'] = 0;
            };
        }

        if ($this->editingKey === 'qty') {
            if (empty($val) || !is_numeric($val)) {
                $this->saleDetails[$this->editingIndex]['qty'] = 1;
            };
        }

        if ($this->editingKey === 'discount_amount') {
            if (empty($val) || !is_numeric($val)) {
                $this->saleDetails[$this->editingIndex]['discount_amount'] = 0;
            } else {
                $this->saleDetails[$this->editingIndex]['discount_amount'] = $this->saleDetails[$this->editingIndex]['discount_amount'];
            };
        }

        $this->updateAmountAndTotal();
    }

    public function removeFromSale($index)
    {
        unset($this->saleDetails[$index]);
        $this->saleDetails = array_values($this->saleDetails);
    }


    public function addFirstItem()
    {
        if ($this->items && $this->items->count() > 0) {
            $item = $this->items->first();
            $this->isDirty = true;
            return $this->setItem($item);
        } else {
            return false;
        }
    }

    public function addItem(Item $item, $index)
    {
        $this->isDirty = true;
		$this->editingIndex = $index;
        return $this->setItem($item);
    }

    public function addNewRowToBottom()
    {
        $this->pushEmptyRow();
    }

    public function addNewRow($index)
    {
        if (empty($this->saleDetails[$index]['item_code'])) {
            return false;
        }

        if (($index + 1) < count($this->saleDetails)) {
            return false;
        }
        $this->pushEmptyRow();

        return true;
    }

    public function mount()
    {
        $this->authorize('create', Sale::class);
        $this->resetValidation();
        $this->reset();
        $this->pushEmptyRow();

        $this->store_id = app('Store')->store_id;
        $this->invoice_no = $this->getInvoiceNo();
        $this->sale_date = today()->toDateString();
        $this->payment_type_id = 1;

        $this->created_user_id = auth()->id();

        $this->customers = Customer::select('id', 'customer_name')->orderBy('customer_name')->get();
        $this->paymentTypes = PaymentType::all('id', 'payment_type_name');
    }

    public function render()
    {
        // if (strlen($this->itemSearch) > 1) {
        //     $filteringIds = [];
        //     if (count($this->saleDetails) > 0) {
        //         $new = array_column($this->saleDetails, 'item_id');
        //         $filteringIds = array_filter($new, fn ($item) => !empty($item));
        //     }
        //     $this->items = Item::where(function ($query) {
        //         $query->where('item_code', 'like', $this->itemSearch. '%')
        //         ->orWhere('item_name', 'like', $this->itemSearch . '%');
        //     })
        //         ->whereNotIn('id', $filteringIds)
        //         ->get();
        // } else {
        //     $this->items = null;
        // }

        // if (strlen($this->itemSearch) > 1) {
            // $filteringIds = [];
            // if (count($this->saleDetails) > 0) {
            //     $new = array_column($this->saleDetails, 'item_id');
            //     $filteringIds = array_filter($new, fn ($item) => !empty($item));
            // }
            // $this->items = Item::where(function ($query) {
            //     $query->where('item_code', 'like', $this->itemSearch. '%')
            //     ->orWhere('item_name', 'like', $this->itemSearch . '%');
            // })
            //     ->whereNotIn('id', $filteringIds)
            //     ->get();
        // } else {
        //     $this->items = null;
        // }

        return view('livewire.sale.create', [
			'items' => $this->items
		]);
    }

	public function getItemsProperty()
	{
		$filteringIds = [];
		if (count($this->saleDetails) > 0) {
			$new = array_column($this->saleDetails, 'item_id');
			$filteringIds = array_filter($new, fn ($item) => !empty($item));
		}
		return Item::where(function ($query) {
			$query->where('item_code', 'like', $this->itemSearch. '%')
			->orWhere('item_name', 'like', $this->itemSearch . '%');
		})
			->whereNotIn('id', $filteringIds)
			->get();
	}

    protected function setItem($item)
    {
        $this->saleDetails[$this->editingIndex]['rowId'] = $this->rowId++;
        $this->saleDetails[$this->editingIndex]['item_id'] = $item->id;
        $this->saleDetails[$this->editingIndex]['item_code'] = $item->item_code;
        $this->saleDetails[$this->editingIndex]['item_name'] = $item->item_name;
        $this->saleDetails[$this->editingIndex]['unit'] = $item->unit;
        $this->saleDetails[$this->editingIndex]['purchase_price'] = $item->purchase_price;
        $this->saleDetails[$this->editingIndex]['original_price'] = $item->sales_price;
        $this->saleDetails[$this->editingIndex]['price'] = $item->sales_price;
        $this->saleDetails[$this->editingIndex]['qty'] = 1;
        $this->saleDetails[$this->editingIndex]['discount_amount'] = 0;
        $this->reset('itemSearch');
        $this->updateAmountAndTotal();
        return true;
    }

    protected function pushEmptyRow()
    {
        array_push($this->saleDetails, [
			'rowId' => $this->rowId,
            'sale_detail_id' => '',
            'item_id' => '',
            'item_code' => '',
            'item_name' => '',
            'unit' => '',
            'purchase_price' => 0,
            'original_price' => 0,
            'price' => 0,
            'qty' => 0,
            'discount_amount' => 0,
        ]);
    }

    protected function updateAmountAndTotal()
    {
        $this->tax = empty($this->tax) ? 0 : $this->tax;
        $this->discount_amount = empty($this->discount_amount) ? 0 : $this->discount_amount;

        $this->sub_total = 0;
        $this->total = 0;
        foreach ($this->saleDetails	as  $pd) {
            $this->sub_total+= ($pd['price'] * $pd['qty']) - $pd['discount_amount'];
        }

        $this->tax_amount = round(($this->sub_total * $this->tax) / 100);

        $this->total = ($this->sub_total + $this->tax_amount) - $this->discount_amount;

        if ($this->payment_type_id == 1) {
            $this->payment = $this->total;
        }

        $this->checkAndNotifyOnCustomerCredit();
    }

    protected function checkAndNotifyOnCustomerCredit()
    {
        if ($this->payment_type_id == 2) {
            if ($this->current_credit_amt >= $this->credit_amt) {
                $this->creditAmountWarning = 'Customer has reached credit limit.';
            } else {
                $futureCreditAmount = $this->current_credit_amt + $this->total;
                if ($futureCreditAmount > $this->credit_amt) {
                    $this->creditAmountWarning = 'This credit transaction is exceeding customer credit limit.';
                } else {
                    $this->reset('creditAmountWarning');
                }
            }
        } else {
            $this->reset('creditAmountWarning');
        }
    }

    protected function checkPaymentTypeAndUpdateIsPaid()
    {
        if ($this->payment_type_id == 1) {
            $this->is_paid = true;
        } else {
            $this->is_paid = false;
        }
    }

    protected function validateSale()
    {
        return $this->validate([
            'store_id' => 'required|numeric',
            'invoice_no' => 'required|max:50',
            'customer_id' => 'nullable|numeric',
            'sale_date' => 'required|date',
            'due_date' => 'nullable|date',
            'payment_type_id' => 'required|numeric',
            'sub_total' => 'required|numeric|between:0,999999999.99',
            'discount_amount' => 'required|numeric|between:0,999999999.99',
            'tax' => 'required|numeric|between:0,999999999.99',
            'tax_amount' => 'required|numeric|between:0,999999999.99',
            'total' => 'required|numeric|between:0,999999999.99',
            'payment' => 'required|numeric|between:0,999999999.99',
            'is_paid' => 'required|boolean',
            'created_user_id' => 'nullable|numeric',
            'updated_user_id' => 'nullable|numeric',
        ]);
    }

    protected function removeEmptySaleDetails()
    {
        $filtered = array_filter($this->saleDetails, function ($detail) {
            return !empty($detail['item_id']);
        });

        $this->saleDetails = [];
        $this->saleDetails = array_values($filtered);
        $this->updateAmountAndTotal();
    }

    protected function loadComponentData($sale)
    {
        $this->fill($sale);
        $this->sale_id = $sale->id;
        if ($sale->customer_id) {
            $this->fill(Customer::find($sale->customer_id));
        }
    }

    protected function saleDetailTotalDiscount()
    {
        $td = 0;
        foreach ($this->saleDetails as $detail) {
            $td += $detail['discount_amount'];
        }
        return $td;
    }
}
