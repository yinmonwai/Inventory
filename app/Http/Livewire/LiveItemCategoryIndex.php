<?php

namespace App\Http\Livewire;

use App\Models\ItemCategory;
use App\Models\MainItemCategory;
use Livewire\Component;

class LiveItemCategoryIndex extends Component
{
    public $search = '';

    protected $listeners = [
        'created' => '$refresh',
        'updated' => '$refresh',
        'deleted' => '$refresh',
    ];

    public function render()
    {
        return view('livewire.live-item-category-index', [
            'categories' => MainItemCategory::select('id', 'main_item_category_name')->withCount('itemCategories')->get(),
            'subCategories' => ItemCategory::select('id', 'item_category_name')->withCount('items')->get()
        ]);
    }
}
