<?php

namespace App\Policies;

use App\Models\ChargeBalance;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ChargeBalancePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasAccess('charge.view-any');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, ChargeBalance $chargeBalance): bool
    {
        //
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasAccess('charge.create');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, ChargeBalance $chargeBalance): bool
    {
        //
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, ChargeBalance $chargeBalance): bool
    {
        //
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, ChargeBalance $chargeBalance): bool
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, ChargeBalance $chargeBalance): bool
    {
        //
    }
}
