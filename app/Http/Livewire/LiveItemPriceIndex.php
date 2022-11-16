<?php

namespace App\Http\Livewire;

use App\Models\Item;
use App\Models\ItemMain;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class LiveItemPriceIndex extends Component
{
    public $itemMainId;
    public $showChangeModal = false;
    public $itemSubId;
    public $itemMains;
    public $itemSubs;
    public $items;
    public $value = 0;
    public $types = ['amount', 'percent'];
    public $type = 'amount';

    protected $rules = [
        'type' => 'required',
        'value' => ['required', 'integer']
    ];

    function updatingItemMainId()
    {
        $this->reset('itemSubId');
    }

    function mount()
    {
        $this->itemMains = ItemMain::select('id', 'item_main_name')->get();
    }

    function apply() {
        $this->showChangeModal = true;
    }

    function confirmApply()
    {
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
        $this->reset('showChangeModal');
        return redirect(route('item.index'));
    }

    function filteredItems()
    {
        return Item::select('id', 'item_name', 'item_code', 'item_sub_id', 'sales_price')
            ->when(
                $this->itemSubId,
                fn ($q) => $q->where('item_sub_id', $this->itemSubId),
                fn ($q) => $q->when($this->itemMainId, fn ($q) => $q->whereIn('item_sub_id', $this->itemSubs->map->id))
            );
    }

    public function render()
    {
        $itemMain = $this->itemMains->find($this->itemMainId);
        $this->itemSubs = $itemMain?->itemSubs ?? [];

        $this->items = $this->filteredItems()->orderBy('item_name')
            ->get();

        return view('livewire.live-item-price-index');
    }
}
