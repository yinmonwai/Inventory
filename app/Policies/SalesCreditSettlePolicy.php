<?php

namespace App\Policies;

use App\Models\SalesCreditSettle;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class SalesCreditSettlePolicy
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
        if ($user->can('view sale credit settles')) {
            return true;
        }
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\SalesCreditSettle  $salesCreditSettle
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, SalesCreditSettle $salesCreditSettle)
    {
        if ($user->can('view sale credit settles')) {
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
        if ($user->can('add sale credit settle')) {
            return true;
        }
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\SalesCreditSettle  $salesCreditSettle
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, SalesCreditSettle $salesCreditSettle)
    {
        if ($user->can('edit sale credit settle')) {
            return true;
        }
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\SalesCreditSettle  $salesCreditSettle
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, SalesCreditSettle $salesCreditSettle)
    {
        if ($user->can('delete sale credit settle')) {
            return true;
        }
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\SalesCreditSettle  $salesCreditSettle
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, SalesCreditSettle $salesCreditSettle)
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\SalesCreditSettle  $salesCreditSettle
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, SalesCreditSettle $salesCreditSettle)
    {
        //
    }
}
