<?php

namespace App\Http\Livewire;

use App\Models\Item;
use App\Models\ItemCategory;
use App\Models\MainItemCategory;
use App\Traits\WithPrinting;
use Livewire\Component;

class LiveItemIndex extends Component
{
    use WithPrinting;

    public $search = '';
    public $selectedItemCategoryId;
    public $items;
    public $mainItemCategories;
    public $reorderOnly = false;

    public $parentCategoryId;
    public $childCategoryId;
    public $selectedCategoryId;
    public $selectedCategoryTypeIsParent = true;

    public $ids;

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

    public function switchChildCategory($id)
    {
        $this->childCategoryId = $id;
        $this->selectedCategoryId = $id;
        $this->selectedCategoryTypeIsParent = false;
    }

    public function switchParentCategory($id)
    {
        $this->reset('childCategoryId');
        $this->parentCategoryId = $id;
        $this->selectedCategoryId = $id;
        $this->selectedCategoryTypeIsParent = true;
    }

    public function hydrate()
    {
        $this->loadCategories();
    }

    public function mount()
    {
        $this->loadCategories();
        $this->parentCategoryId = $this->mainItemCategories->first()->id;
    }

    public function render()
    {
        $ids = [];
        if ($this->selectedCategoryTypeIsParent) {
            $ids = MainItemCategory::find($this->parentCategoryId)->itemCategories->pluck('id');
        } else {
            array_push($ids, $this->selectedCategoryId);
        }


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
        ->whereIn('item_category_id', $ids)
        ->orderBy('item_name')
        ->get();

        // $category = Item

        // $this->ids = collect();
        // $ic = ItemCategory::where('id', $this->selectedCategoryId)->first();
        // if ($ic->parent_id) { // if has parent then is a child
        //     $this->ids = collect($this->selectedCategoryId);
        // } else {  // is a parent
        //     $this->ids = $ic->itemSubCategory->pluck('id');
        // }

        // $this->items = Item::whereHas('itemCategories', function ($query) {
        //     $query->whereIn('item_categories.id', $this->ids);
        // })->get();



        // $this->items =  Item::when(strlen($this->search) >= 2 ? $this->search : false, function ($query) {
        //     $query->where(function ($query) {
        //         $query->where('item_code', $this->search);
        //         $query->orWhere('item_name', 'like', '%' . $this->search . '%');
        //     });
        // })
        // ->when($this->reorderOnly, function ($query) {
        //     $query->whereColumn('current_qty', '<=', 'reorder');
        // })
        // ->when($this->selectedItemCategoryId, function ($query) {
        //     $query->where('item_category_id', $this->selectedItemCategoryId);
        // })
        // ->orderBy('item_name')
        // ->get();

        return view('livewire.live-item-index');
    }

    public function loadCategories()
    {
        $mainCategories = MainItemCategory::select('id', 'main_item_category_name')
        ->with(['itemCategories' => function ($query) {
            $query->select('id', 'main_item_category_id', 'item_category_name')
            ->withCount('items');
        }])->get();

        foreach ($mainCategories as $mc) {
            $mc->items_count = $mc->itemCategories->sum('items_count');
        }

        $this->mainItemCategories = $mainCategories;
    }
}
