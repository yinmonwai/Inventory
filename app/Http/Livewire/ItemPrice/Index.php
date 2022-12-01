<?php

namespace App\Http\Livewire\ItemPrice;

use App\Models\Item;
use App\Models\ItemMain;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Index extends Component
{
    use AuthorizesRequests;

    public $itemMainId;
    public $itemSubId;
    public $value = 0;
    public $types = ['amount', 'percent'];
    public $type = 'amount';

    protected $listeners = ['apply'];

    protected $rules = [
        'type' => 'required',
        'value' => ['required', 'integer']
    ];

    public function updatingItemMainId()
    {
        $this->reset('itemSubId');
    }

    public function apply()
    {
        if ($this->value === 0) {
            return;
        }
        $this->validate();

        switch ($this->type) {
            case 'amount':
                $raw = "$this->value";
                break;
            case 'percent':
                $value = $this->value * 0.01;
                $raw = "`sales_price` * $value";
                break;
        }

        $this->filteredItems()
            ->update(['sales_price' => DB::raw("`sales_price` + $raw")]);
        $this->emitTo('item-price.confirm', 'hide');
        return redirect(route('item.index'));
    }

    public function filteredItems()
    {
        return Item::select('id', 'item_name', 'item_code', 'item_sub_id', 'sales_price')
            ->when(
                $this->itemSubId,
                fn ($q) => $q->where('item_sub_id', $this->itemSubId),
                fn ($q) => $q->when(
                    $this->itemMainId,
                    fn ($q) => $q->whereHas(
                        'itemSub',
                        fn ($q) => $q->whereRelation('itemMain', 'id', $this->itemMainId)
                    )
                )
            );
    }

    public function mount()
    {
        $this->authorize('edit item');
    }

    public function render()
    {
        $itemMains = ItemMain::select('id', 'item_main_name')->get();
        return view('livewire.item-price.index', [
            'itemMains' => $itemMains,
            'itemSubs' => $itemMains->find($this->itemMainId)?->itemSubs ?? [],
            'items' => $this->filteredItems()->orderBy('item_name')->get(),
        ]);
    }
}
