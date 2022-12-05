<?php

namespace App\Policies;

use App\Models\PurchaseCreditSettle;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class PurchaseCreditSettlePolicy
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
        if ($user->can('view purchase credit settles')) {
            return true;
        }
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\PurchaseCreditSettle  $purchaseCreditSettle
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, PurchaseCreditSettle $purchaseCreditSettle)
    {
        if ($user->can('view purchase credit settles')) {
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
        if ($user->can('add purchase credit settle')) {
            return true;
        }
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\PurchaseCreditSettle  $purchaseCreditSettle
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, PurchaseCreditSettle $purchaseCreditSettle)
    {
        if ($user->can('edit purchase credit settle')) {
            return true;
        }
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\PurchaseCreditSettle  $purchaseCreditSettle
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, PurchaseCreditSettle $purchaseCreditSettle)
    {
        if ($user->can('delete purchase credit settle')) {
            return true;
        }
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\PurchaseCreditSettle  $purchaseCreditSettle
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, PurchaseCreditSettle $purchaseCreditSettle)
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\PurchaseCreditSettle  $purchaseCreditSettle
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, PurchaseCreditSettle $purchaseCreditSettle)
    {
        //
    }
}
