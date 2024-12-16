<?php

namespace App\Policies;

use App\Models\ApiProvider;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ApiproviderPolicy
{
   /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasAccess('apisproviders.view-any');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, ApiProvider $pages): bool
    {
        //
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasAccess('apisproviders.create');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, ApiProvider $pages): bool
    {
        return $user->hasAccess('apisproviders.update');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, ApiProvider $pages): bool
    {
        return $user->hasAccess('apisproviders.delete');
    }

    public function logs(User $user): bool
    {
        return $user->hasAccess('apisproviders.logs');
    }

    public function cronjob(User $user): bool
    {
        return $user->hasAccess('apisproviders.cronjob');
    }
  
}
