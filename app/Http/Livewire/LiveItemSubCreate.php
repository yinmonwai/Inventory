<?php

namespace App\Http\Livewire;

use App\Models\ItemMain;
use App\Models\ItemSub;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class LiveItemSubCreate extends Component
{
    use AuthorizesRequests;

    public $category;
    public $showItemCategoryCreateForm = false;

    protected $listeners = ['createItemSub'];

    protected $rules = [
        'category.item_sub_name' => 'required|string',
        'category.item_sub_code' => 'string|nullable',
        'category.created_user_id' => 'required|integer',
        'category.item_main_id' => 'required|integer',
    ];

    public function create()
    {
        $this->category->created_user_id = auth()->id();

        $this->validate();

        $this->category->save();
        $this->category = null;

        $this->emit('itemSubCreated');

        $this->showItemCategoryCreateForm = false;
    }

    public function createItemSub($itemMainId)
    {
        // $this->authorize('create', ItemCategory::class);

        $this->resetValidation();

        $this->reset();

        $this->category = new ItemSub();
        $this->category->item_main_id = $itemMainId;
        $this->showItemCategoryCreateForm = true;
    }
}
