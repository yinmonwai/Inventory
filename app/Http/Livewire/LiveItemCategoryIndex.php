<?php

namespace App\Http\Livewire;

use App\Models\ItemMain;
use App\Models\ItemSub;
use Livewire\Component;

class LiveItemCategoryIndex extends Component
{
    public $searchCategory = '';
    public $searchSubcategory = '';
    public $selectedItemMainId;
    public $rules = [
        'selectedItemMainId' => 'required|number',
    ];

    protected $listeners = [
        // 'created' => '$refresh',
        // 'updated' => '$refresh',
        // 'deleted' => '$refresh',
        'itemMainCreated' => '$refresh',
        'itemMainUpdated' => '$refresh',
        'itemMainDeleted',

        'itemSubCreated' => '$refresh',
        'itemSubUpdated' => '$refresh',
        'itemSubDeleted' => '$refresh',
    ];

    function updatingSelectedItemMainId() {
        $this->reset('searchCategory', 'searchSubcategory');
    }

    function mount()
    {
        $this->selectedItemMainId = ItemMain::first('id')->id;
    }

    function itemMainDeleted($id)
    {
        if ($this->selectedItemMainId === $id) {
            $this->mount();
        }
    }

    public function render()
    {

        return view('livewire.live-item-category-index', [
            'categories' => ItemMain::select('id', 'item_main_name', 'item_main_code')
                ->withCount('itemSubs')
                ->where('item_main_name', 'like', '%' . $this->searchCategory . '%')
                ->get(),
            'subCategories' => ItemSub::select('id', 'item_sub_name', 'item_sub_code')
                ->withCount('items')
                ->where('item_main_id', $this->selectedItemMainId)
                ->where('item_sub_name', 'like', '%' . $this->searchSubcategory . '%')
                ->get()
        ]);
    }
}
