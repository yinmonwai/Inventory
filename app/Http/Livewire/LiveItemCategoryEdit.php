<?php

namespace App\Http\Livewire;

use App\Models\ItemCategory;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class LiveItemCategoryEdit extends Component
{
    use AuthorizesRequests;

    public $category;
    public $showItemCategoryEditForm = false;

    protected $listeners = ['editItemCategory'];

    protected $rules = [
        'category.item_category_name' => 'required|string',
        'category.updated_user_id' => 'required|integer',
    ];

    public function update()
    {
        $this->category->updated_user_id = auth()->id();

        $this->validate();

        $this->category->update();

        $this->showItemCategoryEditForm = false;

        $this->emit('itemCategoryUpdated');
    }

    public function editItemCategory(ItemCategory $itemCategory)
    {
        // $this->authorize('update', $itemCategory);

        $this->resetValidation();

        $this->reset();

        $this->category = $itemCategory;

        $this->showItemCategoryEditForm = true;
    }

    public function render()
    {
        return view('livewire.live-item-category-edit');
    }
}
