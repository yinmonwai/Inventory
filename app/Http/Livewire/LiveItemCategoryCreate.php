<?php

namespace App\Http\Livewire;

use App\Models\ItemCategory;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class LiveItemCategoryCreate extends Component
{
    use AuthorizesRequests;

    public $category;
    public $showItemCategoryCreateForm = false;

    protected $listeners = ['createItemCategory'];

    protected $rules = [
        'category.item_category_name' => 'required|string',
        'category.created_user_id' => 'required|integer',
    ];

    public function create()
    {
        $this->category->created_user_id = auth()->id();

        $this->validate();

        $this->category->save();

        $this->emit('itemCategoryCreated');

        $this->showItemCategoryCreateForm = false;
    }

    public function createItemCategory()
    {
        // $this->authorize('create', ItemCategory::class);

        $this->resetValidation();

        $this->reset();

        $this->category = new ItemCategory();

        $this->showItemCategoryCreateForm = true;
    }

    public function render()
    {
        return view('livewire.live-item-category-create');
    }
}
