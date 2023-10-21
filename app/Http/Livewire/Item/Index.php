<?php

namespace App\Http\Livewire\Item;

use App\Exports\ItemsExport;
use App\Models\Item;
use App\Models\ItemMain;
use App\Models\ItemSub;
use App\Traits\WithPrinting;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

class Index extends Component
{
    use AuthorizesRequests;
    use WithPrinting;

    public $search = '';

    public $allCount = 0;

    public $itemMains;

    public $reorderOnly = false;

    public $itemMainId;

    public $itemSubId;

    public $currentPage = 1;

    public $perPage = 30;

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
            'items' => $this->items->get(),
        ];

        return $this->printToPDF('pdf.items-list-pdf', $data, $date, 'Items-List', 'L');
    }

    public function export()
    {
        $date = now()->format('Y-m-d');
        $data = [
            'list_type' => $this->getListType(),
            'items' => $this->items->get(),
        ];

        $name = 'Items-List';
        $printOutTime = now()->format('Y_m_d_Hi');
        $name = "{$printOutTime}_$name.xlsx";

        return Excel::download(new ItemsExport($data, $date), $name);
    }

    public function getListType()
    {
        if ($main = $this->itemMains->find($this->itemMainId)) {
            $list_type = $main->item_main_name;
            if ($sub = $main?->itemSubs->find($this->itemSubId)) {
                $list_type .= ' - '.$sub->item_sub_name;
            }
        } else {
            $list_type = 'All';
        }

        if ($this->reorderOnly) {
            $list_type .= '(Reorder)';
        }

        return $list_type;
    }

    public function resetItemSubId()
    {
        $this->reset('itemSubId');
    }

    public function updatedItemSubId($v)
    {
        $this->itemMainId = ItemSub::find($v)?->itemMain->id;
    }

    public function mount()
    {
        $this->authorize('viewAny', Item::class);
    }

    public function getItemsProperty()
    {
        $itemSubIds = $this->itemMainId
            ? ($this->itemSubId
                ? [$this->itemSubId]
                : $this->itemMains->find($this->itemMainId)->itemSubs->pluck('id')
            ) : [];

        return Item::orderBy('item_code')
            ->when(
                $this->search && strlen($this->search) >= 2,
                function ($query) {
                    $query->where(function ($query) {
                        $query->where('item_code', 'like', $this->search.'%');
                        $query->orWhere('item_name', 'like', '%'.$this->search.'%');
                    });
                }
            )
            ->when($this->reorderOnly, function ($query) {
                $query->whereColumn('current_qty', '<=', 'reorder');
            })
            ->when(count($itemSubIds), fn ($q) => $q->whereIn('item_sub_id', $itemSubIds));
    }

    public function render()
    {
        $this->loadCategories();

        return view('livewire.item.index', [
            'items' => $this->items->paginate($this->currentPage * $this->perPage),
        ]);
    }

    public function updating()
    {
        $this->reset('currentPage');
    }

    public function load()
    {
        $this->currentPage++;
    }

    public function loadCategories()
    {
        $itemMains = ItemMain::select('id', 'item_main_name')
            ->with(['itemSubs' => function ($query) {
                $query->select('id', 'item_main_id', 'item_sub_name')
                    ->withCount('items');
            }])->get();

        $allCount = 0;

        foreach ($itemMains as $itemMain) {
            $allCount += $itemMain->items_count = $itemMain->itemSubs->sum('items_count');
        }

        $this->fill(compact('itemMains', 'allCount'));
    }
}
