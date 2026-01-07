<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Project;
use App\Models\User;

class ProjectPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        // Admins and observers can view project lists
        return $user->is_admin || $user->isObserver();
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Project $project): bool
    {
        // Admin can view their own projects
        if ($user->is_admin && $user->id === $project->user_id) {
            return true;
        }

        // Observer can view any project (read-only)
        if ($user->isObserver()) {
            return true;
        }

        // Worker can view project if they have at least one task assigned in it
        if (! $user->is_admin && ! $user->isObserver()) {
            return $project->tasks()->where('user_id', $user->id)->exists();
        }

        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        // Only admins can create projects
        return $user->is_admin;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Project $project): bool
    {
        // Only admins who own the project can update it
        // Observers cannot update projects at policy level
        return $user->is_admin && $user->id === $project->user_id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Project $project): bool
    {
        // Only admins who own the project can delete it
        // Observers cannot delete projects
        return $user->is_admin && $user->id === $project->user_id;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Project $project): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Project $project): bool
    {
        return false;
    }
}
