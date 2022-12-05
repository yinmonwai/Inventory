<?php

namespace App\Http\Livewire\CreditReceivable;

use App\Models\Customer;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Index extends Component
{
    public $date_from;
    public $date_to;

    protected $listeners = ['reloadCreditReceivables' => '$refresh'];

    public function mount()
    {
        $this->date_from = today()->subDay(1)->toDateString();
        $this->date_to = today()->toDateString();
    }

    public function render()
    {
        return view('livewire.credit-receivable.index', [
            'customers' => Customer::all()
        ]);
    }
}
