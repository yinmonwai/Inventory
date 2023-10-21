<?php

namespace App\Http\Livewire\Purchase;

use App\Models\Item;
use App\Models\PaymentType;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Traits\WithInvoicing;
use App\Traits\WithPrinting;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Create extends Component
{
    use WithInvoicing;
    use WithPrinting;

    public $suppliers;

    public $paymentTypes;

    public $itemSearch = '';

    public $items;

    public $purchaseDetails = [];

    // Purchase Table Fill
    public $purchase_id;

    public $store_id;

    public $purchase_date;

    public $invoice_no;

    public $supplier_id;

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

    // Supplier fills
    public $supplier_name;

    public $credit_day;

    public $credit_amt = 0;

    public $current_credit_amt = 0;

    public $editingIndex;

    public $editingKey;

    public $isDirty = false;

    public $transactionCompleted = false;

    public $creditAmountWarning;

    protected $rules = [
        'purchaseDetails.*.item_code' => 'required|string',
        'purchaseDetails.*.price' => 'required|numeric|between:0,999999999.99',
        'purchaseDetails.*.qty' => 'required|integer',
    ];

    public function redirectToHome()
    {
        return redirect()->route('purchase.index');
    }

    public function print()
    {
        $data = [];
        $data['invoice_no'] = $this->invoice_no;
        $data['supplier_name'] = $this->supplier_name;
        $data['date'] = $this->purchase_date;
        $data['sub_total'] = $this->sub_total;
        $data['discount_amount'] = $this->discount_amount;
        $data['tax_amount'] = $this->tax_amount;
        $data['total'] = $this->total;
        $data['payment'] = $this->payment;
        $data['balance'] = $this->total - $this->payment;
        $data['purchaseDetails'] = $this->purchaseDetails;

        return $this->printToPDF('pdf.purchase-invoice-pdf', $data, today()->toDateString(), "Purchase_Invoice_{$this->invoice_no}", 'P', 'A5');
    }

    public function save()
    {
        if (! $this->isDirty) {
            return $this->creditAmountWarning = 'Error in Transaction.';
        }

        if (empty($this->purchaseDetails)) {
            return $this->creditAmountWarning = 'Error in Transaction. Items are empty.';
        }

        $this->removeEmptyPurchaseDetails();

        $this->checkPaymentTypeAndUpdateIsPaid();

        $this->validate();

        $validatedPurchase = $this->validatePurchase();

        return DB::transaction(function () use ($validatedPurchase) {
            $purchase = Purchase::create($validatedPurchase);

            foreach ($this->purchaseDetails as $detail) {
                $purchase->purchaseDetails()->create([
                    'item_id' => $detail['item_id'],
                    'price' => $detail['price'],
                    'qty' => $detail['qty'],
                ]);

                $item = Item::find($detail['item_id']);
                $item->update(['purchase_price' => $detail['price']]);
                $item->increment('current_qty', $detail['qty']);
            }

            if ($this->payment_type_id == 2) {
                $supplier = Supplier::find($validatedPurchase['supplier_id']);
                $supplier->increment('current_credit_amt', $validatedPurchase['total'] - $validatedPurchase['payment']);
            }

            $this->resetExcept(['purchase_id', 'suppliers', 'paymentTypes', 'purchaseDetails', 'supplier_name']);
            $this->loadComponentData($purchase);
            $this->transactionCompleted = true;

            return $this->print();
        });
    }

    public function updatedPurchaseDate()
    {
        if ($this->credit_day) {
            $this->due_date = Carbon::parse($this->purchase_date)->addDays($this->credit_day);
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
        // $this->checkAndNotifyOnSupplierCredit();
    }

    public function updatedSupplierId()
    {
        $supplier = Supplier::find($this->supplier_id);
        if ($supplier) {
            $this->fill($supplier);
            $this->due_date = Carbon::parse($this->purchase_date)->addDays($this->credit_day);
        // $this->checkAndNotifyOnSupplierCredit();
        } else {
            $this->reset(['credit_day', 'credit_amt', 'current_credit_amt', 'due_date', 'supplier_id', 'creditAmountWarning']);
        }
    }

    public function updatedPurchaseDetails($val, $key)
    {
        $exploded = explode('.', $key);
        $this->editingIndex = $exploded[0];
        $this->editingKey = $exploded[1];

        if ($this->editingKey === 'item_code') {
            $this->itemSearch = $val;
        }

        if ($this->editingKey === 'price') {
            if (empty($val) || ! is_numeric($val)) {
                $this->purchaseDetails[$this->editingIndex]['price'] = 0;
            }
        }

        if ($this->editingKey === 'qty') {
            if (empty($val) || ! is_numeric($val)) {
                $this->purchaseDetails[$this->editingIndex]['qty'] = 1;
            }
        }

        if ($this->editingKey === 'discount_amount') {
            if (empty($val) || ! is_numeric($val)) {
                $this->purchaseDetails[$this->editingIndex]['discount_amount'] = 0;
            } else {
                $this->purchaseDetails[$this->editingIndex]['discount_amount'] = $this->purchaseDetails[$this->editingIndex]['discount_amount'] * -1;
            }
        }

        $this->updateAmountAndTotal();
    }

    public function removeFromPurchase($index)
    {
        unset($this->purchaseDetails[$index]);
        $this->purchaseDetails = array_values($this->purchaseDetails);
    }

    public function addFirstItem($index)
    {
        $this->editingIndex = $index;

        if ($this->items && $this->items->count() > 0) {
            $item = $this->items->first();
            $this->isDirty = true;

            return $this->setItem($item);
        } elseif (! $this->itemSearch && $this->purchaseDetails[$index]['item_code']) {
            return true;
        }

        return false;
    }

    public function addItem(Item $item, $index)
    {
        $this->editingIndex = $index;

        $this->isDirty = true;

        return $this->setItem($item);
    }

    public function addNewRowToBottom()
    {
        $this->pushEmptyRow();
    }

    public function addNewRow($index)
    {
        if (empty($this->purchaseDetails[$index]['item_code'])) {
            return false;
        }

        if (($index + 1) < count($this->purchaseDetails)) {
            return false;
        }
        $this->pushEmptyRow();

        return true;
    }

    public function mount()
    {
        $this->resetValidation();
        $this->reset();
        $this->pushEmptyRow();

        $this->store_id = app('Store')->store_id;

        if (app('Store')->store_type_id == 2) {
            $this->supplier_name = 'Default Supplier';
        }

        $this->purchase_date = today()->toDateString();
        $this->payment_type_id = 2;
        $this->supplier_id = 1;

        $this->created_user_id = auth()->id();

        $this->suppliers = Supplier::select('id', 'supplier_name')->orderBy('supplier_name')->get();
        $this->paymentTypes = PaymentType::all('id', 'payment_type_name');
    }

    public function render()
    {
        if (strlen($this->itemSearch) > 1) {
            $filteringIds = [];
            if (count($this->purchaseDetails) > 0) {
                $new = array_column($this->purchaseDetails, 'item_id');
                $filteringIds = array_filter($new, fn ($item) => ! empty($item));
            }
            $this->items = Item::where(function ($query) {
                $query->where('item_code', 'like', $this->itemSearch.'%')
                ->orWhere('item_name', 'like', $this->itemSearch.'%');
            })
                ->whereNotIn('id', $filteringIds)
                ->get();
        } else {
            $this->items = null;
        }

        return view('livewire.purchase.create');
    }

    protected function setItem($item)
    {
        $this->purchaseDetails[$this->editingIndex]['item_id'] = $item->id;
        $this->purchaseDetails[$this->editingIndex]['item_code'] = $item->item_code;
        $this->purchaseDetails[$this->editingIndex]['item_name'] = $item->item_name;
        $this->purchaseDetails[$this->editingIndex]['unit'] = $item->unit;
        $this->purchaseDetails[$this->editingIndex]['price'] = $item->purchase_price;
        $this->purchaseDetails[$this->editingIndex]['qty'] = 1;
        $this->reset('itemSearch');
        $this->updateAmountAndTotal();

        return true;
    }

    protected function pushEmptyRow()
    {
        array_push($this->purchaseDetails, [
            'purchase_detail_id' => '',
            'item_id' => '',
            'item_code' => '',
            'item_name' => '',
            'unit' => '',
            'price' => 0,
            'qty' => 0,
        ]);
    }

    protected function updateAmountAndTotal()
    {
        $this->tax = empty($this->tax) ? 0 : $this->tax;
        $this->discount_amount = empty($this->discount_amount) ? 0 : $this->discount_amount;

        $this->sub_total = 0;
        $this->total = 0;
        foreach ($this->purchaseDetails	as  $pd) {
            $this->sub_total += $pd['price'] * $pd['qty'];
        }

        $this->tax_amount = round(($this->sub_total * $this->tax) / 100);

        $this->total = ($this->sub_total + $this->tax_amount) - $this->discount_amount;

        if ($this->payment_type_id == 1) {
            $this->payment = $this->total;
        }

        // $this->checkAndNotifyOnSupplierCredit();
    }

    protected function checkAndNotifyOnSupplierCredit()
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

    protected function validatePurchase()
    {
        return $this->validate([
            'store_id' => 'required|numeric',
            'invoice_no' => 'required|max:50',
            'supplier_id' => 'nullable|numeric',
            'purchase_date' => 'required|date',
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

    protected function removeEmptyPurchaseDetails()
    {
        $filtered = array_filter($this->purchaseDetails, function ($detail) {
            return ! empty($detail['item_id']);
        });

        $this->purchaseDetails = [];
        $this->purchaseDetails = array_values($filtered);
        $this->updateAmountAndTotal();
    }

    protected function loadComponentData($purchase)
    {
        $this->fill($purchase);

        $this->purchase_id = $purchase->id;

        if ($purchase->supplier_id) {
            $this->fill(Supplier::find($purchase->supplier_id));
        }
    }
}
