<?php

namespace App\Http\Livewire\StockOut;

use App\Models\Item;
use App\Models\StockOut;
use App\Models\StockoutType;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Create extends Component
{
    use AuthorizesRequests;

    public $stock_out_date;

    public $item_id;

    public $qty = 1;

    public $price = 0;

    public $stockout_type_id;

    public $remark;

    public $created_user_id;

    public $stockOutTypes = [];

    public $items;

    public $itemSearch = '';

    public $showStockoutCreateForm = false;

    protected $listeners = ['createStockout'];

    protected $rules = [
        'stock_out_date' => 'required|date',
        'item_id' => 'required|integer',
        'qty' => 'required|numeric|between:1,9999',
        'price' => 'required|numeric|between:0,999999999.99',
        'stockout_type_id' => 'required|integer',
        'remark' => 'nullable|string',
        'created_user_id' => 'required|integer',
    ];

    public function create()
    {
        $validated = $this->validate();

        DB::transaction(function () use ($validated) {
            StockOut::create($validated);
            $item = Item::find($validated['item_id']);
            $item->decrement('current_qty', $validated['qty']);

            $this->emit('stockoutCreated');
            $this->showStockoutCreateForm = false;
        });
    }

    public function createStockout()
    {
        $this->authorize('create', StockOut::class);

        $this->resetValidation();
        $this->reset();

        $this->stockOutTypes = StockOutType::all('id', 'stockout_type_name');
        $this->stock_out_date = today()->toDateString();
        $this->created_user_id = auth()->id();
        $this->showStockoutCreateForm = true;
    }

    public function updatedQty($val)
    {
        if (empty($val)) {
            $this->qty = 1;
        }
    }

    public function updatedPrice($val)
    {
        if (empty($val)) {
            $this->price = 0;
        }
    }

    public function addFirstItem()
    {
        $item = $this->items->first();
        $this->itemSearch = $item->item_name;
        $this->price = $item->sales_price;
        $this->item_id = $item->id;
    }

    // public function setItem($id, $name)
    public function addItem($id, $name)
    {
        $item = $this->items->where('id', $id)->first();
        $this->itemSearch = $item->item_name;
        $this->price = $item->sales_price;
        $this->item_id = $id;
    }

    public function render()
    {
        if ($this->showStockoutCreateForm) {
            $this->items = Item::select('id', 'item_name', 'item_code')
            // $this->items = Item::query()
            ->when(strlen($this->itemSearch) > 2 ? $this->itemSearch : false, function ($query) {
                $query->where(function ($query) {
                    $query->where('item_name', 'like', '%'.$this->itemSearch.'%')
                    ->orWhere('item_code', 'like', $this->itemSearch.'%');
                });
            })
            ->orderBy('item_name')
            ->get();
        }

        return view('livewire.stock-out.create');
    }
}
