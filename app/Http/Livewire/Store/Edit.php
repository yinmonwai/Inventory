<?php

namespace App\Http\Livewire\Store;

use App\Models\Store;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class Edit extends Component
{
    use AuthorizesRequests;

    public $store;
    public $showStoreUpdateForm = false;

    protected $listeners = ['changeStoreSetting'];

    protected $rules = [
        'store.store_name' => 'nullable|string',
        'store.phone' => 'nullable|string',
        'store.email' => 'nullable|email',
        'store.address' => 'nullable|string',
        'store.is_visible' => 'required|boolean',
        'store.updated_user_id' => 'required|numeric',
    ];

    public function update() 
    {
        $this->store->updated_user_id = auth()->id();

        $this->validate();

        $this->store->update();

        $this->showStoreUpdateForm = false;
    }

    public function changeStoreSetting()
    {
        $this->authorize('edit store');

        $this->reset();
        $this->resetValidation();

        $this->store = Store::first();
        $this->showStoreUpdateForm = true;
    }

    public function render()
    {
        return view('livewire.store.edit');
    }
}
