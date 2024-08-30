<?php

namespace App\Policies;

use App\Models\Levels;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class LevelsPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasAccess('levels.view-any');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Levels $levels): bool
    {
        //
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasAccess('levels.create');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Levels $levels): bool
    {
        return $user->hasAccess('levels.update');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Levels $levels): bool
    {
        return $user->hasAccess('levels.delete');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Levels $levels): bool
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Levels $levels): bool
    {
        //
    }
}
