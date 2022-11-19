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
    public $itemSubcategories = [];
    public $item;
    public $showItemCreateForm = false;

    protected $listeners = ['createItem'];

    protected $rules = [
        'selectedItemMainId' => 'required|integer',
        'item.item_sub_id' => 'required|integer',
        'item.item_code' => 'required|string|unique:items,item_code',
        'item.item_name' => 'required|string',
        'item.unit' => 'required|string',
        'item.sales_price' => 'required|integer',
        'item.reorder' => 'required|integer',
        'item.created_user_id' => 'required|integer',
    ];

    public function create()
    {
        $this->item->created_user_id = auth()->id();

        $this->validate();

        $this->item->save();

        $this->emit('itemCreated');
        $this->showItemCreateForm = false;
    }

    function updatingSelectedItemMainId($value)
    {
        $this->itemSubcategories = ItemSub::select('id', 'item_sub_name')->where('item_main_id', $value)->get();
        unset($this->item->item_sub_id);
    }

    public function createItem($itemMainId, $itemSubId = null)
    {
        // $this->authorize('create', Item::class);

        $this->resetValidation();
        $this->reset();

        $this->itemCategories = ItemMain::all('id', 'item_main_name');
        $this->selectedItemMainId = $itemMainId ?? $this->itemCategories->first()->id;
        $this->updatingSelectedItemMainId($this->selectedItemMainId);

        $this->item = new Item();
        $this->item->item_sub_id = $itemSubId;

        $this->showItemCreateForm = true;
    }

    public function render()
    {
        return view('livewire.item.create');
    }
}
