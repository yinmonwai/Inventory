<?php

namespace App\Http\Livewire\Sale;

use App\Models\Customer;
use App\Models\Item;
use App\Models\PaymentType;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\SaleEditLog;
use App\Traits\WithInvoicing;
use App\Traits\WithPrinting;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Edit extends Component
{
    use AuthorizesRequests;
    use WithInvoicing;
    use WithPrinting;

    public $customers;

    public $paymentTypes;

    public $itemSearch = '';

    // public $items;

    public $saleDetails = [];

    // Sales Table Fill
    public $sale_id;

    public $store_id;

    public $sale_date;

    public $invoice_no;

    public $customer_id;

    public $original_customer_id;

    public $due_date;

    public $is_paid;

    public $payment_date;

    public $payment_type_id;

    public $original_payment_type_id;

    public $sub_total = 0;

    public $discount = 0;

    public $discount_amount = 0;

    public $tax = 0;

    public $tax_amount = 0;

    public $total = 0;

    public $original_total = 0;

    public $payment = 0;

    public $original_payment = 0;

    public $created_user_id;

    public $updated_user_id;

    // Customer fills
    public $customer_name;

    public $credit_day;

    public $credit_amt = 0;

    public $current_credit_amt = 0;

    public $editingIndex;

    public $editingKey;

    public $deletingItem;

    public $deletingIndex;

    public $deletingSaleDetails = [];

    public $isDirty = false;

    public $customerChanged = false;

    public $paymentTypeChanged = false;

    public $showItemRemoveConfirmation = false;

    public $creditAmountWarning;

    protected $rules = [
        'saleDetails.*.item_code' => 'required|string',
        'saleDetails.*.purchase_price' => 'required|numeric|between:0,999999999.99',
        'saleDetails.*.original_price' => 'required|numeric|between:0,999999999.99',
        'saleDetails.*.price' => 'required|numeric|between:0,999999999.99',
        'saleDetails.*.qty' => 'required|integer',
        'saleDetails.*.discount_amount' => 'required|numeric',
    ];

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

        return $this->printToPDF('pdf.sale-invoice-pdf', $data, today()->toDateString(), "Invoice_{$this->invoice_no}", 'P', $this->getPrintSize(), $this->getMarginX());
    }

    public function update()
    {
        if (! $this->isDirty) {
            return $this->creditAmountWarning = 'Error in Transaction.';
        }
        $this->removeEmptySaleDetails();

        $this->checkPaymentTypeAndUpdateIsPaid();

        $this->validate();

        $validatedSale = $this->validateSale();

        DB::transaction(function () use ($validatedSale) {
            $sale = Sale::find($this->sale_id);
            SaleEditLog::create([
                ...$sale->only([
                    'store_id',
                    'sale_date',
                    'invoice_no',
                    'customer_id',
                    'sub_total',
                    'discount',
                    'discount_amount',
                    'tax',
                    'tax_amount',
                    'total',
                    'due_date',
                    'is_paid',
                    'payment_date',
                    'payment_type_id',
                ]),
                'edited_date' => today()->toDateString(),
                'created_user_id' => auth()->id(),
            ]);
            $sale->update($validatedSale);

            // $updatableSaleDetails = array_filter($this->saleDetails, fn ($detail) => !is_null($detail['sale_detail_id']));
            // if (count($updatableSaleDetails) > 0) {
            //     foreach ($updatableSaleDetails as $detail) {
            //         SaleDetail::find($detail['sale_detail_id'])->update([
            //             'price' => $detail['price'],
            //             'qty' => $detail['qty'],
            //             'discount_amount' => $detail['discount_amount'],
            //         ]);
            //         Item::find($detail['item_id'])->increment('current_qty', ($detail['original_qty'] - $detail['qty']));
            //     }
            // }

            // $creatableSaleDetails = array_filter($this->saleDetails, fn ($detail) => is_null($detail['sale_detail_id']));
            // if (count($creatableSaleDetails) > 0) {
            //     foreach ($creatableSaleDetails as $detail) {
            //         SaleDetail::create([
            //             'sale_id' => $this->sale_id,
            //             'item_id' => $detail['item_id'],
            //             'purchase_price' => $detail['purchase_price'],
            //             'original_price' => $detail['original_price'],
            //             'price' => $detail['price'],
            //             'qty' => $detail['qty'],
            //             'discount_amount' => $detail['discount_amount'],
            //         ]);

            //         Item::find($detail['item_id'])->decrement('current_qty', $detail['qty']);
            //     }
            // }
            foreach ($this->saleDetails as $detail) {
                $saleDetail = SaleDetail::find($detail['sale_detail_id']);
                $fields = [
                    'sale_id' => $this->sale_id,
                    'item_id' => $detail['item_id'],
                    'purchase_price' => $detail['purchase_price'],
                    'original_price' => $detail['original_price'],
                    'price' => $detail['price'],
                    'qty' => $detail['qty'],
                    'discount_amount' => $detail['discount_amount'],
                ];
                if ($saleDetail) {
                    // $saleDetail->item->increment('current_qty', $detail['qty']);
                    $saleDetail->item->increment('current_qty', $detail['original_qty']);
                    $saleDetail->item->decrement('current_qty', $detail['qty']);

                    $saleDetail->update($fields);
                } else {
                    SaleDetail::create($fields);
                    Item::find($detail['item_id'])->decrement('current_qty', $detail['qty']);
                }
            }

            if (count($this->deletingSaleDetails) > 0) {
                foreach ($this->deletingSaleDetails as $detail) {
                    SaleDetail::find($detail['sale_detail_id'])->delete();
                    Item::find($detail['item_id'])->increment('current_qty', $detail['qty']);
                }

                $this->reset('deletingSaleDetails');
            }

            if ($this->payment_type_id == 1) {
                if ($this->paymentTypeChanged) {
                    Customer::find($this->original_customer_id)->decrement('current_credit_amt', $this->original_total - $this->original_payment);
                }
            } else {
                if ($this->customerChanged) {
                    if ($this->original_customer_id) {
                        if (! $this->paymentTypeChanged) {
                            Customer::find($this->original_customer_id)->decrement('current_credit_amt', $this->original_total - $this->original_payment);
                        }
                    }
                    Customer::find($this->customer_id)->increment('current_credit_amt', $this->total - $this->payment);
                } else {
                    $customer = Customer::find($this->customer_id);

                    if ($this->paymentTypeChanged) {
                        $customer->increment('current_credit_amt', $this->total - $this->payment);
                    } else {
                        $lastCustomerCredit = $this->original_total - $this->original_payment;
                        $newCustomerCredit = $this->total - $this->payment;

                        if ($newCustomerCredit > $lastCustomerCredit) {
                            Customer::find($this->customer_id)->increment('current_credit_amt', $newCustomerCredit - $lastCustomerCredit);
                        } elseif ($newCustomerCredit < $lastCustomerCredit) {
                            Customer::find($this->customer_id)->decrement('current_credit_amt', $lastCustomerCredit - $newCustomerCredit);
                        }
                    }
                }
            }

            $this->resetExcept(['sale_id', 'customers', 'paymentTypes']);
            $this->loadComponentData(Sale::find($this->sale_id));
        });
    }

    public function updatedPayment()
    {
        $this->isDirty = true;
    }

    public function updatedSaleDate()
    {
        if ($this->credit_day) {
            $this->due_date = Carbon::parse($this->sale_date)->addDays($this->credit_day);
        }

        $this->isDirty = true;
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

        if ($this->original_customer_id == $this->customer_id) {
            $this->customerChanged = false;
        // $this->isDirty = false;
        } else {
            $this->customerChanged = true;
            $this->isDirty = true;
        }
    }

    public function updatedDueDate()
    {
        $this->isDirty = true;
    }

    public function updatedPaymentTypeId()
    {
        if ($this->original_payment_type_id == $this->payment_type_id) {
            $this->paymentTypeChanged = false;
            if ($this->payment_type_id == 2) {
                $this->payment = $this->original_payment;
            }
            $this->updateAmountAndTotal();
        } else {
            $this->paymentTypeChanged = true;
            $this->isDirty = true;
            if ($this->payment_type_id == 2) {
                $this->payment = $this->original_payment;
            }
            $this->updateAmountAndTotal();
        }
    }

    public function updatedTax()
    {
        $this->isDirty = true;
        $this->updateAmountAndTotal();
    }

    public function updatedDiscountAmount()
    {
        $this->isDirty = true;
        $this->updateAmountAndTotal();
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
            if (empty($val) || ! is_numeric($val)) {
                $this->saleDetails[$this->editingIndex]['price'] = 0;
            }
        }

        if ($this->editingKey === 'qty') {
            if (empty($val) || ! is_numeric($val)) {
                $this->saleDetails[$this->editingIndex]['qty'] = 1;
            }
        }

        if ($this->editingKey === 'discount_amount') {
            if (empty($val) || ! is_numeric($val)) {
                $this->saleDetails[$this->editingIndex]['discount_amount'] = 0;
            } else {
                $this->saleDetails[$this->editingIndex]['discount_amount'] = $this->saleDetails[$this->editingIndex]['discount_amount'];
            }
        }

        $this->isDirty = true;
        $this->updateAmountAndTotal();
    }

    public function removeFromSale($index)
    {
        if (empty($this->saleDetails[$index]['sale_detail_id'])) {
            unset($this->saleDetails[$index]);
            $this->saleDetails = array_values($this->saleDetails);
            $this->updateAmountAndTotal();
        } else {
            $this->deletingIndex = $index;
            $this->deletingItem = $this->saleDetails[$index];
            $this->showItemRemoveConfirmation = true;
        }
    }

    public function doNotDeleteItem()
    {
        $this->showItemRemoveConfirmation = false;
        $this->reset(['deletingIndex', 'deletingItem']);
    }

    public function deleteItem()
    {
        unset($this->saleDetails[$this->deletingIndex]);
        $this->saleDetails = array_values($this->saleDetails);
        array_push($this->deletingSaleDetails, $this->deletingItem);
        $this->updateAmountAndTotal();
        $this->isDirty = true;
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

    public function mount(Sale $sale)
    {
        $this->authorize('update', $sale);
        $this->loadComponentData($sale);

        $this->customers = Customer::select('id', 'customer_name')->orderBy('customer_name')->get();
        $this->paymentTypes = PaymentType::all('id', 'payment_type_name');
    }

    public function render()
    {
        // if (strlen($this->itemSearch) > 1) {
        //     $filteringIds = [];
        //     if (count($this->saleDetails) > 0) {
        //         $new = array_column($this->saleDetails, 'item_id');
        //         $filteringIds = array_filter($new, fn ($item) => ! empty($item));
        //     }
        //     $this->items = Item::where(function ($query) {
        //         $query->where('item_code', 'like', $this->itemSearch.'%')
        //         ->orWhere('item_name', 'like', $this->itemSearch.'%');
        //     })
        //         ->whereNotIn('id', $filteringIds)
        //         ->get();
        // } else {
        //     $this->items = null;
        // }

        return view('livewire.sale.edit', [
            'items' => $this->items,
        ]);
    }

    public function getItemsProperty()
    {
        $filteringIds = [];
        if (count($this->saleDetails) > 0) {
            $new = array_column($this->saleDetails, 'item_id');
            $filteringIds = array_filter($new, fn ($item) => ! empty($item));
        }

        return Item::where(function ($query) {
            $query->where('item_code', 'like', $this->itemSearch.'%')
            ->orWhere('item_name', 'like', $this->itemSearch.'%');
        })
            ->whereNotIn('id', $filteringIds)
            ->get();
    }

    protected function setItem($item)
    {
        // $this->saleDetails[$this->editingIndex]['sale_detail_id'] = null;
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
            $this->sub_total += ($pd['price'] * $pd['qty']) - $pd['discount_amount'];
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
            return ! empty($detail['item_id']);
        });

        $this->saleDetails = [];
        $this->saleDetails = array_values($filtered);
        $this->updateAmountAndTotal();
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
                'purchase_price' => $detail->purchase_price,
                'original_price' => $detail->original_price,
                'price' => $detail->price,
                'qty' => $detail->qty,
                'discount_amount' => $detail->discount_amount,
                'original_qty' => $detail->qty,
            ]);
        }
    }

    protected function loadComponentData($sale)
    {
        $this->fill($sale);
        $this->sale_id = $sale->id;
        $this->original_customer_id = $sale->customer_id;
        $this->original_payment_type_id = $sale->payment_type_id;
        $this->original_total = $sale->total;
        $this->original_payment = $sale->payment;
        $this->loadSaleDetails($sale);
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

        return $td * -1;
    }
}
