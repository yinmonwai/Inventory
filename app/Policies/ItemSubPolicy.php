<?php

namespace App\Policies;

use App\Models\ItemSub;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ItemSubPolicy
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
     * @param  \App\Models\ItemSub  $itemSub
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, ItemSub $itemSub)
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
     * @param  \App\Models\ItemSub  $itemSub
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, ItemSub $itemSub)
    {
        if ($user->can('edit category')) {
            return true;
        }
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\ItemSub  $itemSub
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, ItemSub $itemSub)
    {
        if ($user->can('delete category')) {
            return true;
        }
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\ItemSub  $itemSub
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, ItemSub $itemSub)
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\ItemSub  $itemSub
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, ItemSub $itemSub)
    {
        //
    }
}
