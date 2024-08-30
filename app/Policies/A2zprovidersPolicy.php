<?php

namespace App\Policies;

use App\Models\A2zproviders;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class A2zprovidersPolicy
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
    public function view(User $user, A2zproviders $pages): bool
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
    public function update(User $user, A2zproviders $pages): bool
    {
        return $user->hasAccess('smmproviders.update');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, A2zproviders $pages): bool
    {
        return $user->hasAccess('smmproviders.delete');
    }
  
}
