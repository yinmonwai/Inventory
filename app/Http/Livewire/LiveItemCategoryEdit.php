<?php

namespace App\Http\Livewire;

use App\Models\ItemMain;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class LiveItemCategoryEdit extends Component
{
    use AuthorizesRequests;

    public $category;
    public $showItemCategoryEditForm = false;

    protected $listeners = ['editItemMain'];

    protected $rules = [
        'category.item_main_name' => 'required|string',
        'category.item_main_code' => 'nullable|string',
        'category.updated_user_id' => 'required|integer',
    ];

    public function update()
    {
        $this->category->updated_user_id = auth()->id();

        $this->validate();

        $this->category->update();

        $this->showItemCategoryEditForm = false;

        $this->emit('itemMainUpdated');
    }

    public function editItemMain(ItemMain $itemMain)
    {
        // $this->authorize('update', $itemCategory);

        $this->resetValidation();

        $this->reset();

        $this->category = $itemMain;

        $this->showItemCategoryEditForm = true;
    }
}
