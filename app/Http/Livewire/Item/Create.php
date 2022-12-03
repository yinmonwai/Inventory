<?php

namespace App\Http\Livewire\Item;

use App\Models\Item;
use App\Models\ItemMain;
use App\Models\ItemSub;
use App\Models\ItemType;
use App\Models\Store;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class Create extends Component
{
    use AuthorizesRequests;

    public $itemCategories;
    public $selectedItemMainId;
    public $itemSubcategories;
    public $item;
    public $showItemCreateForm = false;

    protected $listeners = ['createItem'];

    protected $rules = [
        'selectedItemMainId' => 'required|integer',
        'item.item_sub_id' => 'required|integer',
        'item.item_code' => 'required|string|unique:items,item_code',
        'item.item_name' => 'required|string',
        'item.unit' => 'nullable|string',
        'item.sales_price' => 'nullable|numeric|between:0,999999999.99',
        'item.purchase_price' => 'nullable|numeric|between:0,999999999.99',
        'item.reorder' => 'nullable|numeric|between:0,999999999',
        'item.opening_qty' => 'nullable|numeric|between:0,999999999',
        'item.created_user_id' => 'required|integer',
    ];

    public function create()
    {
        $this->item->created_user_id = auth()->id();

        if (empty($this->item->sales_price)) {
            $this->item->sales_price = 0;
        }

        if (empty($this->item->purchase_price)) {
            $this->item->purchase_price = 0;
        }

        if (empty($this->item->reorder)) {
            $this->item->reorder = 0;
        }

        if (empty($this->item->opening_qty)) {
            $this->item->opening_qty = 0;
        } else {
            $this->item->current_qty = $this->item->opening_qty;
        }

        $this->validate();
        $this->item->save();

        $this->emit('itemCreated');
        $this->showItemCreateForm = false;
    }

    public function updatingSelectedItemMainId($value)
    {
        unset($this->item->item_sub_id);
        $this->itemSubcategories = ItemSub::select('id', 'item_sub_name')->where('item_main_id', $value)->get();
    }

    public function createItem($itemMainId, $itemSubId)
    {
        $this->authorize('create', Item::class);
        $this->resetValidation();
        $this->reset();

        $this->itemCategories = ItemMain::all('id', 'item_main_name');
        $this->selectedItemMainId = $itemMainId ?: $this->itemCategories->first()->id;
        $this->updatingSelectedItemMainId($this->selectedItemMainId);

        $this->item = new Item();
        $this->item->sales_price = 0;
        $this->item->purchase_price = 0;
        $this->item->reorder = 0;
        $this->item->opening_qty = 0;

        $this->item->item_sub_id = $itemSubId ?: $this->itemSubcategories->first()->id;

        $this->showItemCreateForm = true;
    }

    public function render()
    {
        return view('livewire.item.create');
    }
}
