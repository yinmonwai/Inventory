<?php

namespace App\Http\Livewire\Item;

use App\Models\Item;
use App\Models\ItemCategory;
use App\Models\ItemMain;
use App\Models\ItemSub;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Edit extends Component
{
    use AuthorizesRequests;

    public $itemCategories;
    public $selectedItemMainId;
    public $itemSubcategories = [];
    public $showItemEditForm = false;

    // Item Fills
    public $item_id;
    public $item_sub_id;
    public $item_code;
    public $item_name;
    public $unit;
    public $purchase_price;
    public $sales_price;
    public $reorder;
    public $opening_qty;
    public $original_opening_qty;
    public $current_qty;
    public $updated_user_id;


    protected $listeners = ['editItem'];


    protected function rules()
    {
        return [
            'selectedItemMainId' => 'required|integer',
            'item_sub_id' => 'required|integer',
            'item_code' => 'required|string|unique:items,item_code,' . $this->item_id,
            'item_name' => 'required|string',
            'unit' => 'nullable|string',
            'sales_price' => 'nullable|numeric|between:0,999999999.99',
            'purchase_price' => 'nullable|numeric|between:0,999999999.99',
            'reorder' => 'nullable|numeric|between:0,999999999',
            'opening_qty' => 'nullable|numeric|between:0,999999999',
            'updated_user_id' => 'required|integer',
        ];
    }


    public function update()
    {
        $this->updated_user_id = auth()->id();

        if (empty($this->sales_price)) {
            $this->sales_price = 0;
        }

        if (empty($this->purchase_price)) {
            $this->purchase_price = 0;
        }

        if (empty($this->reorder)) {
            $this->reorder = 0;
        }

        if (empty($this->opening_qty)) {
            $this->opening_qty = 0;
        }

        $this->validate();
        DB::transaction(function () {
            $item = Item::find($this->item_id);
            $item->update([
                'item_sub_id' => $this->item_sub_id,
                'item_code' => $this->item_code,
                'item_name' => $this->item_name,
                'unit' => $this->unit,
                'purchase_price' => $this->purchase_price,
                'sales_price' => $this->sales_price,
                'reorder' => $this->reorder,
                'updated_user_id' => $this->updated_user_id,
            ]);

            $item->increment('opening_qty', ($this->opening_qty - $this->original_opening_qty));
            $item->increment('current_qty', ($this->opening_qty - $this->original_opening_qty));

            $this->emit('itemUpdated');
            $this->showItemEditForm = false;
        });
    }

    public function updatingSelectedItemMainId($value)
    {
        unset($this->item_sub_id);
        $this->itemSubcategories = ItemSub::select('id', 'item_sub_name')->where('item_main_id', $value)->get();
    }

    public function editItem(Item $item)
    {
        $this->authorize('update', $item);

        $this->resetValidation();
        $this->reset();

        $this->itemCategories = ItemMain::all('id', 'item_main_name');
        $this->selectedItemMainId = ItemSub::find($item->item_sub_id)->itemMain->id;
        $this->updatingSelectedItemMainId($this->selectedItemMainId);
        $this->fill($item);
        $this->item_id = $item->id;
        $this->original_opening_qty = $item->opening_qty;

        $this->showItemEditForm = true;
    }
}
