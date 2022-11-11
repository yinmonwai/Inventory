<?php

namespace App\Http\Livewire;

use App\Models\Item;
use App\Models\ItemCategory;
use App\Traits\WithPrinting;
use Livewire\Component;

class LiveItemIndex extends Component
{
    use WithPrinting;

    public $search = '';
    public $selectedItemCategoryId;
    public $items;
    public $itemCategories;
    public $reorderOnly = false;

    protected $listeners = [
        'itemCreated' => '$refresh',
        'itemUpdated' => '$refresh',
        'itemDeleted' => '$refresh',
    ];


    public function print()
    {
        $date = now()->format('Y-m-d');
        $data = [
            'list_type' => $this->reorderOnly ? 'Reorder Only' : 'All Items',
            'data' => $this->items,
        ];

        return $this->printToPDF('pdf.items-list-pdf', $data, $date, 'Items-List', 'P');
    }

    public function mount()
    {
        $this->itemCategories = ItemCategory::all('id', 'item_category_name');
    }

    public function render()
    {
        $this->items =  Item::when(strlen($this->search) >= 2 ? $this->search : false, function ($query) {
            $query->where(function ($query) {
                $query->where('item_code', $this->search);
                $query->orWhere('item_name', 'like', '%' . $this->search . '%');
            });
        })
        ->when($this->reorderOnly, function ($query) {
            $query->whereColumn('current_qty', '<=', 'reorder');
        })
        ->when($this->selectedItemCategoryId, function ($query) {
            $query->where('item_category_id', $this->selectedItemCategoryId);
        })
        ->orderBy('item_name')
        ->get();

        return view('livewire.live-item-index');
    }
}
