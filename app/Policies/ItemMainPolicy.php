<?php

namespace App\Policies;

use App\Models\ItemMain;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ItemMainPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function viewAny(User $user)
    {
        if ($user->can('view categories')) {
            return true;
        }
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\ItemMain  $itemMain
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, ItemMain $itemMain)
    {
        if ($user->can('view categories')) {
            return true;
        }
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        if ($user->can('add category')) {
            return true;
        }
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\ItemMain  $itemMain
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, ItemMain $itemMain)
    {
        if ($user->can('edit category')) {
            return true;
        }
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\ItemMain  $itemMain
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, ItemMain $itemMain)
    {
        if ($user->can('delete category')) {
            return true;
        }
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\ItemMain  $itemMain
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, ItemMain $itemMain)
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\ItemMain  $itemMain
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, ItemMain $itemMain)
    {
        //
    }
}
