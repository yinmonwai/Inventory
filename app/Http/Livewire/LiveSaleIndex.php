<?php

namespace App\Http\Livewire;

use App\Models\Sale;
use Livewire\Component;

class LiveSaleIndex extends Component
{
    protected $listeners = ['saleCreated' => '$refresh'];

    public function render()
    {
        return view('livewire.live-sale-index', [
            'sales' => Sale::all()
        ]);
    }
}
