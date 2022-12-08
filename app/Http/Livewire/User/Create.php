<?php

namespace App\Http\Livewire\User;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class Create extends Component
{
    use AuthorizesRequests;

    public $user;
    public $role;
    public $roles = [];

    public $name;
    public $username;
    public $user_code;
    public $gender;
    public $nrc;
    public $dob;
    public $email;
    public $phone;
    public $address;
    public $password;
    public $created_user_id;

    public $showUserCreateForm = false;

    protected $listeners = ['createUser'];

    protected $rules = [
        'name' => 'required|string',
        'user_code' => 'required|string|unique:users,user_code',
        'username' => 'required|string',
        'gender' => 'nullable|string',
        'nrc' => 'nullable|string',
        'dob' => 'nullable|date',
        'email' => 'nullable|email|unique:users,email',
        'phone' => 'nullable|string',
        'address' => 'nullable|string',
        'password' => 'required|string',
        'created_user_id' => 'required|integer'
    ];


    public function create()
    {
        $validated = $this->validate();
        $validated['password'] = Hash::make($validated['password']);

        DB::transaction(function () use ($validated) {
            $user = User::create($validated);
            $user->assignRole($this->role);
        });


        $this->emit('reloadUsers');
        $this->showUserCreateForm = false;
    }

    public function createUser()
    {
        $this->authorize('create', User::class);

        $this->resetValidation();
        $this->reset();

        $this->roles = Role::select('id', 'name')->orderBy('id')->get();
        $this->created_user_id = auth()->id();
        $this->showUserCreateForm = true;
    }

    public function render()
    {
        return view('livewire.user.create');
    }
}
