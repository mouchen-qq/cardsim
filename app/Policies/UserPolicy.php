<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\Response;

class UserPolicy
{
   /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasAccess('admins.view-any');
    } 

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, User $model): bool
    {
        //
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasAccess('admins.create');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, User $model): bool
    {
        return $user->hasAccess('admins.update');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, User $model): bool
    {
        return $user->hasAccess('admins.delete');
    }
    public function userviewAny(User $user): bool
    {
        return $user->hasAccess('users.view-any');
    } 

    /**
     * Determine whether the user can create models.
     */
    public function usercreate(User $user): bool
    {
        return $user->hasAccess('users.create');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function userupdate(User $user, User $model): bool
    {
        return $user->hasAccess('users.update');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function userdelete(User $user, User $model): bool
    {
        return $user->hasAccess('users.delete');
    }

    public function distviewAny(User $user): bool
    {
        return $user->hasAccess('dists.view-any');
    } 

    /**
     * Determine whether the user can create models.
     */
    public function distcreate(User $user): bool
    {
        return $user->hasAccess('dists.create');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function distupdate(User $user, User $model): bool
    {
        return $user->hasAccess('dists.update');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function distdelete(User $user, User $model): bool
    {
        return $user->hasAccess('dists.delete');
    }

    public function lastlogin(User $user): bool
    {
        return $user->hasAccess('lastlogins.view-any');
    }

    public function offlineusers(User $user): bool
    {
        return $user->hasAccess('offlineusers.view-any');
    }
    public function blackuserid(User $user): bool
    {
        return $user->hasAccess('blackuserid.view-any');
    }

}
