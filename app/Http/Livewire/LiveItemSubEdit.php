<?php

namespace App\Http\Livewire;

use App\Models\ItemSub;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class LiveItemSubEdit extends Component
{
    use AuthorizesRequests;

    public $category;
    public $showItemCategoryEditForm = false;

    protected $listeners = ['editItemSub'];

    protected $rules = [
        'category.item_sub_name' => 'required|string',
        'category.item_sub_code' => 'nullable|string',
        'category.updated_user_id' => 'required|integer',
    ];

    public function update()
    {
        $this->category->updated_user_id = auth()->id();

        $this->validate();

        $this->category->update();

        $this->showItemCategoryEditForm = false;

        $this->emit('itemSubUpdated');
    }

    public function editItemSub(ItemSub $itemSub)
    {
        // $this->authorize('update', $itemCategory);

        $this->resetValidation();

        $this->reset();

        $this->category = $itemSub;

        $this->showItemCategoryEditForm = true;
    }
}
