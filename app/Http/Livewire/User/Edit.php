<?php

namespace App\Http\Livewire\User;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;

class Edit extends Component
{
    use AuthorizesRequests;

    public $user;
    public $image;
    public $role;
    public $roles = [];

    public $user_id;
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
    public $updated_user_id;

    public $showUserUpdateForm = false;

    protected $listeners = ['editUser'];

    protected function rules()
    {
        return [
            'name' => 'required|string',
            'user_code' => 'required|string|unique:users,user_code,'.$this->user_id,
            'username' => 'required|string',
            'gender' => 'nullable|string',
            'nrc' => 'nullable|string',
            'dob' => 'nullable|date',
            'email' => 'nullable|email|unique:users,email,'.$this->user->id,
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
            'password' => 'nullable|string',
            'updated_user_id' => 'required|integer'
        ];
    }

    public function update()
    {
        $validated = $this->validate();

        if (isset($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }


        try {
            DB::transaction(function () use ($validated) {
                $this->user->update($validated);
                $this->user->syncRoles($this->role);
                $this->showUserUpdateForm = false;
                $this->emit('reloadUsers');
            });
        } catch (\Exception $e) {
            dd($e->getMessage());
        }
    }

    public function editUser(User $user)
    {
        $this->authorize('viewAny', $user);

        $this->resetValidation();
        $this->reset();

        $this->fill($user);
        $this->user_id = $user->id;

        $this->user = $user->load('roles');
        $this->user = $user;
        $this->role = $this->user->hasAnyRole(Role::all()) ? $this->user->roles->first()->id : null;
        $this->updated_user_id = auth()->id();

        $this->roles = Role::all('id', 'name');

        $this->showUserUpdateForm = true;
    }

    public function render()
    {
        return view('livewire.user.edit');
    }

    protected function checkAndUpdateImage()
    {
        if ($this->image) {
            if ($this->user->image) {
                Storage::delete($this->user->image);
            }
            $this->user->image = $this->image->store('avatars');
        }
    }
}
