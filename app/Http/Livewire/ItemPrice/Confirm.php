<?php

namespace App\Http\Livewire\ItemPrice;

use Livewire\Component;

class Confirm extends Component
{
    public $show = false;
    protected $listeners = ['confirm', 'hide'];
    function confirm()
    {
        $this->show = true;
    }

    function hide()
    {
        $this->show = false;
    }

    public function render()
    {
        return view('livewire.item-price.confirm');
    }
}
