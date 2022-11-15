<?php

namespace App\Http\Livewire;

use App\Models\User;
use Livewire\Component;

class LiveUserView extends Component
{
    public $search = '';

    protected $listeners = [
        'reloadUsers' => '$refresh',
    ];

    public function render()
    {
        return view('livewire.live-user-view', [
            // 'users' => User::with('roles')
            'users' => User::when(strlen($this->search) > 1 ? $this->search : false, function ($query) {
                $query
                ->where('user_code', 'like', '%'.$this->search.'%')
                ->orWhere('name', 'like', '%'.$this->search.'%')
                ->orWhere('username', 'like', '%'.$this->search.'%');
            })
            ->get()
        ]);
    }
}
