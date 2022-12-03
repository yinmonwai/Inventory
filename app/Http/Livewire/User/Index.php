<?php

namespace App\Http\Livewire\User;

use App\Exports\UsersExport;
use App\Models\User;
use App\Traits\WithPrinting;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

class Index extends Component
{
    use WithPrinting;
    use AuthorizesRequests;

    public $search = '';
    public $users;

    protected $listeners = [
        'reloadUsers' => '$refresh',
    ];

    public function export()
    {
        $data = ['users' => $this->users];
        $printOutTime = now()->format('Y_m_d_Hi');

        return Excel::download(new UsersExport($data, now()->format('Y-m-d')), "{$printOutTime}_Users.xlsx");
    }

    public function print()
    {
        $data = ['users' => $this->users];

        return $this->printToPDF('pdf.users-pdf', $data, today()->toDateString(), "Users", 'L');
    }

    public function mount()
    {
        $this->authorize('viewAny', User::class);
    }

    public function render()
    {
        return view('livewire.user.index', [
            'users' => $this->users = User::when(strlen($this->search) > 1 ? $this->search : false, function ($query) {
                $query
                ->where('user_code', 'like', '%'.$this->search.'%')
                ->orWhere('name', 'like', '%'.$this->search.'%')
                ->orWhere('username', 'like', '%'.$this->search.'%');
            })
            ->get()
        ]);
    }
}
