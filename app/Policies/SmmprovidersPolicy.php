<?php

namespace App\Policies;

use App\Models\Smmproviders;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class SmmprovidersPolicy
{
   /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasAccess('smmproviders.view-any');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Pages $pages): bool
    {
        //
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasAccess('smmproviders.create');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Pages $pages): bool
    {
        return $user->hasAccess('smmproviders.update');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Pages $pages): bool
    {
        return $user->hasAccess('smmproviders.delete');
    }
    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Pages $pages): bool
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Pages $pages): bool
    {
        //
    }
}
