<?php

namespace App\Http\Livewire\Setting;

use App\Models\Store;
use Livewire\Component;

class Printer extends Component
{
    public $store;

    public $showPrinterSetupModal = false;

    protected $listeners = ['changePrintSetting'];

    protected $rules = [
        'store.is_slip_printer' => 'required|boolean'
    ];

    public function update()
    {
        $this->validate();
        $this->store->update();

        $this->showPrinterSetupModal = false;
    }

    public function changePrintSetting()
    {
        $this->resetValidation();
        $this->reset();

        $this->store = app('Store');

        $this->showPrinterSetupModal = true;
    }
    public function render()
    {
        return view('livewire.setting.printer');
    }
}
