<?php

namespace App\Http\Livewire\StockOut;

use App\Models\Item;
use App\Models\StockOut;
use App\Models\StockoutType;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Edit extends Component
{
    use AuthorizesRequests;

    public $stockout_id;

    public $stock_out_date;

    public $item_id;

    public $original_item_id;

    public $qty;

    public $price;

    public $stockout_type_id;

    public $remark;

    public $updated_user_id;

    public $original_stock_out_qty;

    public $stockOutTypes = [];

    public $items;

    public $itemSearch = '';

    public $showStockoutEditForm = false;

    protected $listeners = ['editStockout'];

    protected $rules = [
        'stock_out_date' => 'required|date',
        'item_id' => 'required|integer',
        'qty' => 'required|numeric',
        'price' => 'required|numeric|between:0,999999999.99',
        'stockout_type_id' => 'required|integer',
        'remark' => 'nullable|string',
        'updated_user_id' => 'required|integer',
    ];

    public function update()
    {
        DB::transaction(function () {
            $validated = $this->validate();

            $stockout = StockOut::find($this->stockout_id);

            $stockout->update($validated);

            if ($this->original_item_id == $validated['item_id']) {
                $item = Item::find($validated['item_id']);

                $item->increment('current_qty', $this->original_stock_out_qty);

                $item->decrement('current_qty', $validated['qty']);
            } else {
                Item::find($this->original_item_id)->increment('current_qty', $this->original_stock_out_qty);

                Item::find($validated['item_id'])->decrement('current_qty', $validated['qty']);
            }

            $this->emit('stockoutUpdated');

            $this->reset();
        });
    }

    public function editStockout(StockOut $stockOut)
    {
        $this->authorize('update', $stockOut);

        $this->resetValidation();
        $this->reset();

        $this->fill($stockOut);
        $this->original_item_id = $stockOut->item_id;
        $this->itemSearch = $stockOut->item?->item_name;
        $this->stockout_id = $stockOut->id;
        $this->original_stock_out_qty = $this->qty;
        $this->updated_user_id = auth()->id();

        $this->stockOutTypes = StockoutType::all('id', 'stockout_type_name');

        $this->showStockoutEditForm = true;
    }

    public function addFirstItem()
    {
        $item = $this->items->first();
        $this->itemSearch = $item->item_name;
        $this->item_id = $item->id;
    }

    public function addItem($id, $name)
    {
        $this->itemSearch = $name;
        $this->item_id = $id;
    }

    public function render()
    {
        if ($this->showStockoutEditForm) {
            if (strlen($this->itemSearch) > 1) {
                $this->items = Item::where(function ($query) {
                    $query->where('item_code', 'like', $this->itemSearch.'%')
                    ->orWhere('item_name', 'like', $this->itemSearch.'%');
                })
                    ->get();
            } else {
                $this->items = null;
            }
        }

        return view('livewire.stock-out.edit');
    }
}
