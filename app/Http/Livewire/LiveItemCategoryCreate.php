<?php

namespace App\Http\Livewire;

use App\Models\ItemMain;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class LiveItemCategoryCreate extends Component
{
    use AuthorizesRequests;

    public $category;
    public $showItemCategoryCreateForm = false;

    protected $listeners = ['createItemMain'];

    protected $rules = [
        'category.item_main_name' => 'required|string',
        'category.item_main_code' => 'string|nullable',
        'category.created_user_id' => 'required|integer',
    ];

    public function create()
    {
        $this->category->created_user_id = auth()->id();

        $this->validate();

        $this->category->save();

        $this->emit('itemMainCreated');

        $this->showItemCategoryCreateForm = false;
    }

    public function createItemMain()
    {
        // $this->authorize('create', ItemCategory::class);

        $this->resetValidation();

        $this->reset();

        $this->category = new ItemMain();

        $this->showItemCategoryCreateForm = true;
    }
}
