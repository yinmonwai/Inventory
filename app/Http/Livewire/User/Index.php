<?php

namespace App\Http\Livewire\User;

use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;

class Index extends Component
{
    use AuthorizesRequests;

    public $search = '';

    protected $listeners = [
        'reloadUsers' => '$refresh',
    ];

    public function mount()
    {
        $this->authorize('viewAny', User::class);
    }

    public function render()
    {
        return view('livewire.user.index', [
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
