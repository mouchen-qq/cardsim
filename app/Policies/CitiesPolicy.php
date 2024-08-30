<?php

namespace App\Policies;

use App\Models\Cities;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CitiesPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasAccess('cities.view-any');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Cities $cities): bool
    {
        //
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasAccess('cities.create');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Cities $cities): bool
    {
        return $user->hasAccess('cities.update');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Cities $cities): bool
    {
        return $user->hasAccess('cities.delete');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Cities $cities): bool
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Cities $cities): bool
    {
        //
    }
}
