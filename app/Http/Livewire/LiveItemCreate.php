<?php

namespace App\Http\Livewire;

use App\Models\Item;
use App\Models\ItemCategory;
use App\Models\ItemType;
use App\Models\Store;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class LiveItemCreate extends Component
{
    use AuthorizesRequests;

    public $itemCategories;
    public $item;
    public $showItemCreateForm = false;

    protected $listeners = ['createItem'];

    protected $rules = [
        'item.item_category_id' => 'required|integer',
        'item.item_code' => 'required|string|unique:items,item_code',
        'item.item_name' => 'required|string',
        'item.unit' => 'required|string',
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

    public function createItem()
    {
        // $this->authorize('create', Item::class);

        $this->resetValidation();
        $this->reset();

        $this->itemCategories = ItemCategory::all('id', 'item_category_name');
        $this->item = new Item();
        $this->showItemCreateForm = true;
    }
}
