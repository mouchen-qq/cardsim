<?php

namespace App\Policies;

use App\Models\CompanyNotes;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CompanyNotesPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAccess('notes.view-any');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, CompanyNotes $notes): bool
    {
        return $user->hasAccess('notes.view');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasAccess('notes.create');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, CompanyNotes $notes): bool
    {
        return $user->hasAccess('notes.update');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, CompanyNotes $notes): bool
    {
        return $user->hasAccess('notes.delete');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, CompanyNotes $notes): bool
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, CompanyNotes $notes): bool
    {
        //
    }
}
