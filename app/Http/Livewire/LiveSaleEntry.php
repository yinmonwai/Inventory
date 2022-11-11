<?php

namespace App\Http\Livewire;

use App\Models\CashBank;
use App\Models\Customer;
use App\Models\Item;
use App\Models\PaymentType;
use App\Models\Sale;
use App\Traits\WithInvoicing;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class LiveSaleEntry extends Component
{
    use WithInvoicing;

    // Sales Table Fill
    public $store_id;
    public $sale_date;
    public $invoice_no;
    public $customer_id;
    public $due_date;
    public $is_paid;
    public $payment_date;
    public $payment_type_id;
    public $cash_bank_id;
    public $sub_total = 0;
    public $discount = 0;
    public $discount_amount = 0;
    public $tax = 5;
    public $tax_amount = 0;
    public $total = 0;
    public $created_user_id;

    // Customer fills
    public $credit_day;
    public $credit_amt = 0;
    public $current_credit_amt = 0;


    public $item;
    public $itemSearch = '';
    public $searchedItemQty = 1;

    // Sale Detail
    public $saleDetails = [];

    public $creditAmountWarning;

    public $showQtyEditModal = false;
    public $editingIndex;
    public $editingItem;
    public $editingQty;


    public $discountDisabled = false;

    protected $rules = [
        'store_id' => 'required|numeric',
        'invoice_no' => 'required|max:50',
        'customer_id' => 'nullable|numeric',
        'sale_date' => 'required|date',
        'due_date' => 'nullable|date',
        'payment_type_id' => 'required|numeric',
        'cash_bank_id' => 'required|numeric',
        'sub_total' => 'required|numeric|between:0,999999999.99',
        'discount' => 'required|numeric|between:0,999999999.99',
        'discount_amount' => 'required|numeric|between:0,999999999.99',
        'tax' => 'required|numeric|between:0,999999999.99',
        'tax_amount' => 'required|numeric|between:0,999999999.99',
        'total' => 'required|numeric|between:0,999999999.99',
        'is_paid' => 'required|boolean',
        'created_user_id' => 'required|numeric',
    ];

    public function save()
    {
        if (empty($this->saleDetails)) {
            $this->creditAmountWarning = 'Error in Transaction. Items are empty.';
            return $this->dispatchBrowserEvent('focus-search');
        }

        $this->checkPaymentType();

        $validated = $this->validate();

        DB::transaction(function () use ($validated) {
            $sale = Sale::create($validated);

            foreach ($this->saleDetails as $detail) {
                $sale->saleDetails()->create([
                    'item_id' => $detail['item_id'],
                    'price' => $detail['price'],
                    'qty' => $detail['qty'],
                ]);

                Item::find($detail['item_id'])->decrement('current_qty', $detail['qty']);
            }

            if ($this->payment_type_id == 2) {
                Customer::find($validated['customer_id'])->increment('current_credit_amt', $validated['total']);
            }
        });

        $this->resetValidation();
        $this->reset();
        $this->loadDefaultValues();
        $this->dispatchBrowserEvent('focus-search');
    }

    protected function checkPaymentType()
    {
        if ($this->payment_type_id == 1) {
            $this->is_paid = true;
        } else {
            $this->is_paid = false;
        }
    }

    public function updatedPaymentTypeId()
    {
        $this->checkAndNotifyOnCustomerCredit();
    }

    public function updatedSaleDate()
    {
        if ($this->credit_day) {
            $this->due_date = Carbon::parse($this->sale_date)->addDays($this->credit_day);
        }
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

    public function updateQty()
    {
        $this->validate([
            'editingQty' => 'required|numeric|between:0,1000',
        ]);
        $this->saleDetails[$this->editingIndex]['qty'] = $this->editingQty;
        $this->saleDetails[$this->editingIndex]['amount'] = $this->saleDetails[$this->editingIndex]['qty'] * $this->saleDetails[$this->editingIndex]['price'];
        $this->showQtyEditModal = false;
        $this->reset(['editingIndex', 'editingItem', 'editingQty']);
        $this->updateAmountAndTotal();
    }

    public function editSaleItem($index)
    {
        $this->itemSearch = $this->saleDetails[$index]['item_name'];
        $this->searchedItemQty = $this->saleDetails[$index]['qty'];

        $this->editingIndex = $index;
        unset($this->saleDetails[$index]);
        $this->saleDetails = array_values($this->saleDetails);

        $this->dispatchBrowserEvent('focus-search');
    }

    public function removeFromSale($index)
    {
        unset($this->saleDetails[$index]);
        $this->saleDetails = array_values($this->saleDetails);

        $this->updateAmountAndTotal();
    }

    public function addToSale()
    {
        if (!$this->item) {
            return $this->dispatchBrowserEvent('focus-search');
        }

        $itemExist = false;
        for ($i=0; $i < count($this->saleDetails); $i++) {
            if (!isset($this->saleDetails[$i]['id'])) {
                if ($this->saleDetails[$i]['item_id'] == $this->item->id) {
                    $itemExist = true;

                    $this->saleDetails[$i]['qty']+= $this->searchedItemQty;
                    $this->saleDetails[$i]['amount'] = $this->saleDetails[$i]['qty'] * $this->saleDetails[$i]['price'];
                }
            }
        }

        if (!$itemExist) {
            array_push($this->saleDetails, [
                'sale_detail_id' => null,
                'item_id' => $this->item->id,
                'item_name' => $this->item->item_name,
                'unit' => $this->item->unit,
                'price' => $this->item->sales_price,
                'qty' => $this->searchedItemQty,
                'amount' => $this->item->sales_price * $this->searchedItemQty,
            ]);
        }

        $this->reset(['item', 'itemSearch', 'searchedItemQty']);

        $this->updateAmountAndTotal();
        $this->dispatchBrowserEvent('focus-search');
    }

    public function mount()
    {
        $this->loadDefaultValues();
    }

    public function render()
    {
        if (strlen($this->itemSearch) > 2) {
            $this->item = Item::where('item_code', $this->itemSearch)
                ->orWhere('item_name', 'like', '%' . $this->itemSearch . '%')->first();
        } else {
            $this->item = null;
        }

        return view('livewire.live-sale-entry', [
            'customers' => Customer::select('id', 'customer_name')->orderBy('customer_name')->get(),
            'paymentTypes' => PaymentType::all('id', 'payment_type_name'),
            'cashBanks' => CashBank::all('id', 'cash_bank_name'),
        ]);
    }

    public function updatedTax()
    {
        $this->updateAmountAndTotal();
    }

    public function updatedDiscount()
    {
        $this->discount_amount = 0;
        $this->discountDisabled = false;
        $this->updateAmountAndTotal();
    }

    public function updatedDiscountAmount()
    {
        $this->discount = 0;
        $this->discountDisabled = true;
        $this->discount_amount = empty($this->discount_amount) ? 0 : $this->discount_amount;
        $this->updateAmountAndTotal();
    }

    public function updateAmountAndTotal()
    {
        $this->tax = empty($this->tax) ? 0 : $this->tax;
        $this->discount = empty($this->discount) ? 0 : $this->discount;

        $this->sub_total = 0;
        $this->total = 0;
        foreach ($this->saleDetails	as  $pd) {
            $this->sub_total+= ($pd['price'] * $pd['qty']);
        }

        $this->tax_amount = round(($this->sub_total * $this->tax) / 100);

        if (!$this->discountDisabled) {
            $this->discount_amount = round(($this->sub_total * $this->discount) / 100, 5);
        }

        $this->total = ($this->sub_total + $this->tax_amount) - $this->discount_amount;
        $this->checkAndNotifyOnCustomerCredit();
    }

    protected function loadDefaultValues()
    {
        $this->store_id = session('store_id');
        $this->invoice_no = $this->getInvoiceNo();
        $this->sale_date = today()->toDateString();
        $this->payment_type_id = 1;
        $this->cash_bank_id = 1;
        $this->created_user_id = auth()->id();
    }
}
