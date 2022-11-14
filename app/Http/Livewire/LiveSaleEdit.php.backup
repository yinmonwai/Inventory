<?php

namespace App\Http\Livewire;

use App\Models\CashBank;
use App\Models\Customer;
use App\Models\Item;
use App\Models\PaymentType;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Traits\WithInvoicing;
use App\Traits\WithPrinting;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class LiveSaleEdit extends Component
{
    use WithInvoicing;
    use WithPrinting;

    // Sales Table Fill
    public $sale_id;
    public $store_id;
    public $sale_date;
    public $invoice_no;
    public $customer_id;
    public $due_date;
    public $is_paid;
    public $payment_date;
    public $payment_type_id;
    public $old_payment_type_id;
    public $cash_bank_id;
    public $sub_total = 0;
    public $discount = 0;
    public $discount_amount = 0;
    public $tax = 5;
    public $tax_amount = 0;
    public $total = 0;
    public $old_total = 0;

    public $isIncrement;

    // public $created_user_id;
    public $updated_user_id;

    // Customer fills
    public $customer_name;
    public $credit_day;
    public $credit_amt = 0;
    public $current_credit_amt = 0;

    public $futureCreditAmount;
    public $diff_in_amount = 0;

    public $item;
    public $itemSearch = '';
    public $searchedItemQty = 1;

    public $customers;
    public $paymentTypes;
    public $cashBanks;

    // Sale Detail
    public $saleDetails = [];

    public $creditAmountWarning;

    public $showDeleteConfirmationModal = false;
    public $editingIndex;
    public $editingItem;
    public $editingQty;
    public $editingItemSaleDetailId;


    public $discountDisabled = false;

    public $showSaleEditForm = false;

    protected $listeners = ['editSale'];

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
        'updated_user_id' => 'required|numeric',
    ];

    public function print()
    {
        $data = [];
        $data['invoice_no'] = $this->invoice_no;
        $data['customer_name'] = $this->customer_name;
        $data['date'] = now()->format('d-m-Y g:i A');
        $data['sub_total'] = $this->sub_total;
        $data['discount_amount'] = $this->discount_amount;
        $data['tax_amount'] = $this->tax_amount;
        $data['total'] = $this->total;
        $data['saleDetails'] = $this->saleDetails;

        return $this->printToPDF('pdf.sale-invoice-pdf', $data, today()->toDateString(), "Invoice_{$this->invoice_no}", 'P', 'A5');
    }

    public function update()
    {
        if (empty($this->saleDetails)) {
            $this->creditAmountWarning = 'Error in Transaction. Items are empty.';
            return $this->dispatchBrowserEvent('focus-search');
        }

        $this->checkPaymentType();

        $this->updated_user_id = auth()->id();
        $validated = $this->validate();

        DB::transaction(function () use ($validated) {
            $sale = Sale::find($this->sale_id)->update($validated);

            $updatableSaleDetails = array_filter($this->saleDetails, fn ($detail) => !is_null($detail['sale_detail_id']));
            if (count($updatableSaleDetails) > 0) {
                foreach ($updatableSaleDetails as $detail) {
                    SaleDetail::find($detail['sale_detail_id'])->update(['qty' => $detail['qty']]);
                }
            }

            $creatableSaleDetails = array_filter($this->saleDetails, fn ($detail) => is_null($detail['sale_detail_id']));
            if (count($creatableSaleDetails) > 0) {
                foreach ($creatableSaleDetails as $detail) {
                    SaleDetail::create([
                        'sale_id' => $this->sale_id,
                        'item_id' => $detail['item_id'],
                        'price' => $detail['price'],
                        'qty' => $detail['qty'],
                    ]);

                    Item::find($detail['item_id'])->decrement('current_qty', $detail['qty']);
                }
            }


            if ($this->old_payment_type_id == 2) {
                Customer::find($validated['customer_id'])->increment('current_credit_amt', $this->diff_in_amount);
            }
        });

        $this->emit('saleCreated');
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

    public function editSaleItem($index)
    {
        $this->itemSearch = $this->saleDetails[$index]['item_name'];
        $this->searchedItemQty = $this->saleDetails[$index]['qty'];
        $this->editingItemSaleDetailId = $this->saleDetails[$index]['sale_detail_id'];

        $this->editingIndex = $index;
        unset($this->saleDetails[$index]);
        $this->saleDetails = array_values($this->saleDetails);

        $this->dispatchBrowserEvent('focus-search');
    }

    public function delete()
    {
        DB::transaction(function () {
            SaleDetail::find($this->editingItem['sale_detail_id'])->delete();
            item::find($this->editingItem['item_id'])->increment('current_qty', $this->editingItem['qty']);
        });

        unset($this->saleDetails[$this->editingIndex]);
        $this->saleDetails = array_values($this->saleDetails);
        $this->updateAmountAndTotal();

        $this->update();

        $this->showDeleteConfirmationModal = false;
    }

    public function removeFromSale($index)
    {
        if ($this->saleDetails[$index]['sale_detail_id']) {
            $this->editingItem = $this->saleDetails[$index];
            $this->editingIndex = $index;
            $this->showDeleteConfirmationModal = true;
        } else {
            unset($this->saleDetails[$index]);
            $this->saleDetails = array_values($this->saleDetails);
            $this->updateAmountAndTotal();
        }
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
                'sale_detail_id' => $this->editingItemSaleDetailId,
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

    public function editSale(Sale $sale)
    {
        $this->resetValidation();
        $this->reset();
        $this->fill($sale);
        $this->sale_id = $sale->id;
        $this->old_total = $sale->total;
        $this->old_payment_type_id = $this->payment_type_id;

        if ($this->discount == 0 && ($this->discount_amount > 0)) {
            $this->discountDisabled = true;
        }

        if ($this->customer_id) {
            $this->fill(Customer::findOrFail($this->customer_id));
        }

        foreach ($sale->saleDetails as $detail) {
            array_push($this->saleDetails, [
                'sale_detail_id' => $detail->id,
                'item_id' => $detail->item_id,
                'item_name' => $detail->item->item_name,
                'unit' => $detail->item->unit,
                'price' => $detail->price,
                'qty' => $detail->qty,
                'amount' => $detail->qty * $detail->price,
            ]);
        }


        $this->dispatchBrowserEvent('focus-search');
        $this->showSaleEditForm = true;
    }

    public function render()
    {
        if ($this->showSaleEditForm) {
            $this->customers = Customer::select('id', 'customer_name')->orderBy('customer_name')->get();
            $this->paymentTypes = PaymentType::all('id', 'payment_type_name');
            $this->cashBanks = CashBank::all('id', 'cash_bank_name');
        }

        if (strlen($this->itemSearch) > 2) {
            $this->item = Item::where('item_code', $this->itemSearch)
                ->orWhere('item_name', 'like', '%' . $this->itemSearch . '%')->first();
        } else {
            $this->item = null;
        }
        return view('livewire.live-sale-edit');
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

        if ($this->total != $this->old_total) {
            if ($this->total > $this->old_total) {
                $this->diff_in_amount = $this->total - $this->old_total;
                $this->isIncrement = true;
            } else {
                $this->diff_in_amount = ($this->old_total - $this->total) * -1;
                $this->isIncrement = false;
            }
        } else {
            $this->reset(['isIncrement', 'diff_in_amount']);
        }

        $this->checkAndNotifyOnCustomerCredit();
    }

    protected function checkAndNotifyOnCustomerCredit()
    {
        // if (!is_null($this->isIncrement)) {
        //     if ($this->isIncrement) {
        //         $this->diff_in_amount = $this->total - $this->old_total;
        //     } else {
        //     }
        // }

        if ($this->payment_type_id == 2) {
            if ($this->current_credit_amt >= $this->credit_amt) {
                $this->creditAmountWarning = 'Customer has reached credit limit.';
            } else {
                $this->futureCreditAmount = $this->current_credit_amt + ($this->diff_in_amount);
                if ($this->futureCreditAmount > $this->credit_amt) {
                    $this->creditAmountWarning = 'This credit transaction is exceeding customer credit limit.';
                } else {
                    $this->reset('creditAmountWarning');
                }
            }
        } else {
            $this->reset('creditAmountWarning');
        }
    }
}
