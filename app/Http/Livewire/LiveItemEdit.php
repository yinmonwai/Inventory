<?php

namespace App\Http\Livewire;

use App\Models\Item;
use App\Models\ItemCategory;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class LiveItemEdit extends Component
{
    use AuthorizesRequests;

    public $itemCategories;
    public $item;
    public $showItemEditForm = false;

    protected $listeners = ['editItem'];


    protected function rules()
    {
        return [
            'item.item_category_id' => 'required|integer',
            'item.item_code' => 'required|string|unique:items,item_code,'.$this->item->id,
            'item.item_name' => 'required|string',
            'item.unit' => 'required|string',
            'item.reorder' => 'required|integer',
            'item.updated_user_id' => 'required|integer',
        ];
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

        $this->itemCategories = ItemCategory::all('id', 'item_category_name');
        $this->item = $item;

        $this->showItemEditForm = true;
    }
}
