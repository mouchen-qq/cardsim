<?php

namespace App\Policies;

use App\Models\Alerts;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class AlertsPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasAccess('alerts.view-any');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Alerts $alerts): bool
    {
        //
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasAccess('alerts.create');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Alerts $alerts): bool
    {
        return $user->hasAccess('alerts.update');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Alerts $alerts): bool
    {
        return $user->hasAccess('alerts.delete');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Alerts $alerts): bool
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Alerts $alerts): bool
    {
        //
    }
}
