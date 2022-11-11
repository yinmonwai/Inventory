<?php

namespace App\Http\Livewire;

use App\Models\ItemCategory;
use Livewire\Component;

class LiveItemCategoryIndex extends Component
{
    public $search = '';

    protected $listeners = [
        'itemCategoryCreated' => '$refresh',
        'itemCategoryUpdated' => '$refresh',
        'itemCategoryDeleted' => '$refresh',
    ];

    public function render()
    {
        return view('livewire.live-item-category-index', [
            'categories' => ItemCategory::select('id', 'item_category_name')->withCount('items')->get()
        ]);
    }
}
