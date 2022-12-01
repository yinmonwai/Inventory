<?php

namespace App\Http\Livewire\TabletSale;

use App\Models\Customer;
use App\Models\Item;
use App\Models\ItemMain;
use App\Models\ItemSub;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Traits\WithInvoicing;
use App\Traits\WithPrinting;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Create extends Component
{
    use AuthorizesRequests;
    use WithInvoicing;
    use WithPrinting;

    public $itemSearch = '';
    public $itemMains;
    public $selectedItemMainId;
    public $itemSubs;
    public $selectedItemSubId;

    public $selectedSaleDate;

    public $selectedTableIndex;
    public $deletingIndex;
    public $deletingItem;

    public $isDirty = false;
    public $showItemRemoveConfirmation = false;
    public $showInvoicesModal = false;
    public $showQtyEditModal = false;
    public $showPriceEditModal = false;
    public $editingItemQty;
    public $editingItemPrice;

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
    public $original_total = 0;
    public $payment = 0;
    public $created_user_id;
    public $updated_user_id;

    public $sales;
    public $saleDetails = [];
    public $deletingSaleDetails = [];

    protected $rules = [
        'saleDetails.*.item_code' => 'required|string',
        'saleDetails.*.purchase_price' => 'required|numeric|between:0,999999999.99',
        'saleDetails.*.original_price' => 'required|numeric|between:0,999999999.99',
        'saleDetails.*.price' => 'required|numeric|between:0,999999999.99',
        'saleDetails.*.qty' => 'required|integer',
    ];

    public function print()
    {
        $data = [];
        $data['invoice_no'] = $this->invoice_no;
        $data['customer_name'] = 'Default Customer';
        $data['date'] = $this->sale_date;
        $data['sub_total'] = $this->sub_total;
        $data['discount_amount'] = $this->discount_amount;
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
            return;
        }

        $this->validate();

        $validatedSale = $this->validateSale();

        DB::transaction(function () use ($validatedSale) {
            $sale = Sale::updateOrCreate(['id' => $this->sale_id], $validatedSale);

            $updatableSaleDetails = array_filter($this->saleDetails, fn ($detail) => !is_null($detail['sale_detail_id']));
            if (count($updatableSaleDetails) > 0) {
                foreach ($updatableSaleDetails as $detail) {
                    SaleDetail::find($detail['sale_detail_id'])->update([
                        'price' => $detail['price'],
                        'qty' => $detail['qty'],
                    ]);
                    Item::find($detail['item_id'])->increment('current_qty', ($detail['original_qty'] - $detail['qty']));
                }
            }

            $creatableSaleDetails = array_filter($this->saleDetails, fn ($detail) => is_null($detail['sale_detail_id']));
            if (count($creatableSaleDetails) > 0) {
                foreach ($creatableSaleDetails as $detail) {
                    SaleDetail::create([
                        // 'sale_id' => $this->sale_id,
                        'sale_id' => $sale->id,
                        'item_id' => $detail['item_id'],
                        'purchase_price' => $detail['purchase_price'],
                        'original_price' => $detail['original_price'],
                        'price' => $detail['price'],
                        'qty' => $detail['qty'],
                    ]);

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

            // $this->resetExcept([ 'sale_id', 'customers', 'paymentTypes']);
            $this->loadComponentData($sale);
            $this->isDirty = false;
        });
    }

    public function showPriceEditModal()
    {
        $this->editingItemPrice = $this->saleDetails[$this->selectedTableIndex]['price'];
        $this->showPriceEditModal = true;
    }

    public function saveUpdatePrice()
    {
        // fixme needs validation
        $this->saleDetails[$this->selectedTableIndex]['amount'] = $this->saleDetails[$this->selectedTableIndex]['qty'] * $this->saleDetails[$this->selectedTableIndex]['price'];
        $this->updateAmountAndTotal();
        $this->isDirty = true;
        $this->showPriceEditModal = false;
    }

    public function cancelUpdatePrice()
    {
        $this->saleDetails[$this->selectedTableIndex]['price'] = $this->editingItemPrice;
        $this->showPriceEditModal = false;
    }

    public function showQtyEditModal()
    {
        $this->editingItemQty = $this->saleDetails[$this->selectedTableIndex]['qty'];
        $this->showQtyEditModal = true;
    }

    public function saveUpdateQty()
    {
        // fixme needs validation
        $this->saleDetails[$this->selectedTableIndex]['amount'] = $this->saleDetails[$this->selectedTableIndex]['qty'] * $this->saleDetails[$this->selectedTableIndex]['price'];
        $this->updateAmountAndTotal();
        $this->isDirty = true;
        $this->showQtyEditModal = false;
    }

    public function cancelUpdateQty()
    {
        $this->saleDetails[$this->selectedTableIndex]['qty'] = $this->editingItemQty;
        $this->showQtyEditModal = false;
    }

    public function openInvoice()
    {
        $this->selectedSaleDate = today()->toDateString();
        $this->showInvoicesModal = true;
    }

    public function increment()
    {
        $this->saleDetails[$this->selectedTableIndex]['qty'] += 1;
        $this->saleDetails[$this->selectedTableIndex]['amount'] = $this->saleDetails[$this->selectedTableIndex]['qty'] * $this->saleDetails[$this->selectedTableIndex]['price'];
        $this->updateAmountAndTotal();
        $this->isDirty = true;
    }

    public function decrement()
    {
        if ($this->saleDetails[$this->selectedTableIndex]['qty'] > 1) {
            $this->saleDetails[$this->selectedTableIndex]['qty'] -= 1;
            $this->saleDetails[$this->selectedTableIndex]['amount'] = $this->saleDetails[$this->selectedTableIndex]['qty'] * $this->saleDetails[$this->selectedTableIndex]['price'];
            $this->updateAmountAndTotal();
            $this->isDirty = true;
        }
    }

    public function removeFromSale()
    {
        if (empty($this->saleDetails[$this->selectedTableIndex]['sale_detail_id'])) {
            unset($this->saleDetails[$this->selectedTableIndex]);
            $this->saleDetails = array_values($this->saleDetails);
            $this->selectedTableIndex = null;
            $this->updateAmountAndTotal();
        } else {
            $this->deletingIndex = $this->selectedTableIndex;
            $this->deletingItem = $this->saleDetails[$this->selectedTableIndex];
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
        $this->showItemRemoveConfirmation = false;
    }

    public function addToSale(Item $item)
    {
        $itemExist = false;
        for ($i=0; $i < count($this->saleDetails); $i++) {
            if (!isset($this->saleDetails[$i]['id'])) {
                if ($this->saleDetails[$i]['item_id'] == $item->id) {
                    $itemExist = true;

                    $this->saleDetails[$i]['qty']+= 1;
                    $this->saleDetails[$i]['amount'] = $this->saleDetails[$i]['qty'] * $this->saleDetails[$i]['price'];
                }
            }
        }

        if (!$itemExist) {
            array_push($this->saleDetails, [
                'sale_detail_id' => null,
                'item_id' => $item->id,
                'item_code' => $item->item_code,
                'item_name' => $item->item_name,
                'unit' => $item->unit,
                'purchase_price' => $item->purchase_price,
                'original_price' => $item->sales_price,
                'price' => $item->sales_price,
                'qty' => 1,
                'amount' => $item->sales_price,
                'discount_amount' => $item->discount_amount,
                'original_qty' => $item->qty,
            ]);
        }

        $this->updateAmountAndTotal();
        $this->isDirty = true;
    }

    public function updatedSelectedItemMainId()
    {
        $this->itemSubs = ItemSub::select('id', 'item_sub_name')->where('item_main_id', $this->selectedItemMainId)->get();
        if ($this->itemSubs->count() > 0) {
            $this->selectedItemSubId = $this->itemSubs->first()->id;
        } else {
            $this->selectedItemSubId = null;
        }
    }

    public function loadInvoice(Sale $sale)
    {
        $this->loadComponentData($sale);
        $this->showInvoicesModal = false;
    }

    public function newInvoice()
    {
        $this->initializeComponent();
    }

    public function mount()
    {
        $this->authorize('create', Sale::class);

        $this->itemMains = ItemMain::all('id', 'item_main_name');
        $this->selectedItemMainId = $this->itemMains->first()->id;

        $this->itemSubs = ItemSub::select('id', 'item_sub_name')->where('item_main_id', $this->selectedItemMainId)->get();
        $this->selectedItemSubId = $this->itemSubs->first()->id;

        $this->initializeComponent();
    }


    public function render()
    {
        if ($this->showInvoicesModal) {
            $this->sales = Sale::with('customer')
            ->whereDate('sale_date', $this->selectedSaleDate)
            ->where('payment_type_id', 1)
            ->where('created_user_id', auth()->id())
            ->get();
        }
        return view('livewire.tablet-sale.create', [
            'items' => Item::select('id', 'item_sub_id', 'item_name', 'sales_price')
            ->when(strlen($this->itemSearch) >= 2, function ($query) {
                $query->where('item_code', 'like', $this->itemSearch . '%')
                ->orWhere('item_name', 'like', '%' . $this->itemSearch . '%');
            }, function ($query) {
                $query->where('item_sub_id', $this->selectedItemSubId);
            })->get()
        ]);
    }

    protected function initializeComponent()
    {
        $this->resetExcept(['itemMains', 'selectedItemMainId', 'itemSubs', 'selectedItemSubId']);
        // $sale = new Sale();
        // $this->fill($sale);
        // $this->sale_id = null;
        $this->store_id = app('Store')->store_id;
        $this->invoice_no = $this->getInvoiceNo();
        $this->sale_date = today()->toDateString();
        $this->payment_type_id = 1;
        $this->is_paid = true;
        $this->created_user_id = auth()->id();
    }

    protected function updateAmountAndTotal()
    {
        $this->tax = empty($this->tax) ? 0 : $this->tax;
        $this->discount_amount = empty($this->discount_amount) ? 0 : $this->discount_amount;

        $this->sub_total = 0;
        $this->total = 0;
        foreach ($this->saleDetails	as  $pd) {
            $this->sub_total+= $pd['price'] * $pd['qty'];
        }

        $this->tax_amount = round(($this->sub_total * $this->tax) / 100);

        $this->total = ($this->sub_total + $this->tax_amount) - $this->discount_amount;

        if ($this->payment_type_id == 1) {
            $this->payment = $this->total;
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

    protected function loadComponentData($sale)
    {
        $this->fill($sale);
        $this->sale_id = $sale->id;
        $this->original_total = $sale->total;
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
                'purchase_price' => $detail->purchase_price,
                'original_price' => $detail->original_price,
                'price' => $detail->price,
                'qty' => $detail->qty,
                'amount' => $detail->qty * $detail->price,
                'original_qty' => $detail->qty,
            ]);
        }
    }
}
