<?php

namespace App\Http\Livewire;

use App\Models\Item;
use App\Models\ItemCategory;
use App\Models\ItemMain;
use App\Models\ItemSub;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class LiveItemEdit extends Component
{
    use AuthorizesRequests;

    public $itemCategories;
    public $selectedItemMainId;
    public $itemSubcategories = [];
    public $item;
    public $showItemEditForm = false;

    protected $listeners = ['editItem'];


    protected function rules()
    {
        return [
            'item.item_sub_id' => 'required|integer',
            'item.item_code' => 'required|string|unique:items,item_code,' . $this->item->id,
            'item.item_name' => 'required|string',
            'item.unit' => 'required|string',
            'item.reorder' => 'required|integer',
            'item.sales_price' => 'required|integer',
            'item.updated_user_id' => 'required|integer',
        ];
    }

    function updatingSelectedItemMainId($value)
    {
        unset($this->item->item_sub_id);
        $this->itemSubcategories = ItemSub::select('id', 'item_sub_name')->where('item_main_id', $value)->get();
    }

    public function update()
    {
        $this->item->updated_user_id = auth()->id();

        $this->validate();

        $this->item->update();

        $this->emit('itemUpdated');
        $this->showItemEditForm = false;
    }

    public function editItem(Item $item)
    {
        // $this->authorize('update', $item);

        $this->resetValidation();
        $this->reset();

        $this->itemCategories = ItemMain::all('id', 'item_main_name');
        $this->selectedItemMainId = ItemSub::find($item->item_sub_id)->itemMain->id;
        $this->updatingSelectedItemMainId($this->selectedItemMainId);
        $this->item = $item;

        $this->showItemEditForm = true;
    }
}
