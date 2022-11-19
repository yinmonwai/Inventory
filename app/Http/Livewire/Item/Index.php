<?php

namespace App\Http\Livewire\Item;

use App\Exports\ItemsExport;
use App\Models\Item;
use App\Models\ItemMain;
use App\Models\ItemSub;
use App\Traits\WithPrinting;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

class Index extends Component
{
    use WithPrinting;

    public $search = '';
    public $allCount = 0;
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

        'itemMainCreated' => '$refresh',
        'itemMainUpdated' => '$refresh',
        'itemMainDeleted' => '$refresh',

        'itemSubCreated' => '$refresh',
        'itemSubUpdated' => '$refresh',
        'itemSubDeleted' => '$refresh',
    ];


    public function print()
    {
        $date = now()->format('Y-m-d');
        $data = [
            'list_type' => $this->getListType(),
            'items' => $this->items,
        ];

        return $this->printToPDF('pdf.items-list-pdf', $data, $date, 'Items-List', 'L');
    }

    function export()
    {
        $date = now()->format('Y-m-d');
        $data = [
            'list_type' => $this->getListType(),
            'items' => $this->items,
        ];

        $name = 'Items-List';
        $printOutTime = now()->format('Y_m_d_Hi');
        $name = "{$printOutTime}_$name.xlsx";

        return Excel::download(new ItemsExport($data, $date), $name);
    }

    function getListType()
    {
        if ($main = $this->mainItemCategories->find($this->parentCategoryId)) {
            $list_type = $main->item_main_name;
            if ($sub = $main?->itemSubs->find($this->childCategoryId)) {
                $list_type .= ' - ' . $sub->item_sub_name;
            }
        } else {
            $list_type = 'All';
        }

        if ($this->reorderOnly) {
            $list_type .= '(Reorder)';
        }

        return $list_type;
    }

    public function switchChildCategory($id)
    {
        $this->childCategoryId = $id;
        $this->selectedCategoryId = $id;
        $this->selectedCategoryTypeIsParent = false;
        $this->parentCategoryId = ItemSub::find($id)->itemMain->id;
    }

    public function switchParentCategory($id)
    {
        $this->reset('childCategoryId');
        $this->parentCategoryId = $id;
        $this->selectedCategoryId = $id;
        $this->selectedCategoryTypeIsParent = true;
    }

    function resetCategory()
    {
        $this->reset('selectedCategoryId', 'parentCategoryId', 'childCategoryId');
    }

    public function hydrate()
    {
        $this->mount();
    }

    public function mount()
    {
        $this->allCount = $this->loadCategories();
    }

    function updatingParentCategoryId($v)
    {
        if ($v === null) {
            $this->childCategoryId = $this->selectedCategoryId = null;
        }
    }

    public function render()
    {
        $ids = [];
        if ($this->parentCategoryId && $this->selectedCategoryTypeIsParent) {
            $ids = ItemMain::find($this->parentCategoryId)->itemSubs->pluck('id');
        } else if ($this->selectedCategoryId) {
            array_push($ids, $this->selectedCategoryId);
        }

        $this->items =  Item::when($this->search && strlen($this->search) >= 2, function ($query) {
            $query->where(function ($query) {
                $query->where('item_code', 'like', $this->search . '%');
                $query->orWhere('item_name', 'like', '%' . $this->search . '%');
            });
        })
            ->when($this->reorderOnly, function ($query) {
                $query->whereColumn('current_qty', '<=', 'reorder');
            })
            ->when(count($ids), fn ($q) => $q->whereIn('item_sub_id', $ids))
            ->orderBy('item_name')
            // ->take(10)
            ->get();

        return view('livewire.item.index');
    }

    public function loadCategories()
    {
        $itemMains = ItemMain::select('id', 'item_main_name')
            ->with(['itemSubs' => function ($query) {
                $query->select('id', 'item_main_id', 'item_sub_name')
                    ->withCount('items');
            }])->get();

        $count = 0;

        foreach ($itemMains as $itemMain) {
            $count += $itemMain->items_count = $itemMain->itemSubs->sum('items_count');
        }

        $this->mainItemCategories = $itemMains;
        return $count;


        // $mainCategories = MainItemCategory::select('id', 'main_item_category_name')
        // ->with(['itemCategories' => function ($query) {
        //     $query->select('id', 'main_item_category_id', 'item_category_name')
        //     ->withCount('items');
        // }])->get();

        // foreach ($mainCategories as $mc) {
        //     $mc->items_count = $mc->itemCategories->sum('items_count');
        // }

        // $this->mainItemCategories = $mainCategories;
    }
}
