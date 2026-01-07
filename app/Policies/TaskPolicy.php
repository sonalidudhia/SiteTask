<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        // Admins and observers can view task lists
        return $user->is_admin || $user->isObserver();
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Task $task): bool
    {
        // Admin can view any task in their projects
        if ($user->is_admin) {
            return $user->projects()->where('id', $task->project_id)->exists();
        }

        // Observer can view any task (read-only access to all)
        if ($user->isObserver()) {
            return true;
        }

        // Worker can view only their assigned tasks
        return $user->id === $task->user_id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        // Only admins can create tasks
        return $user->is_admin;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Task $task): bool
    {
        // Admin can update tasks in their projects
        if ($user->is_admin) {
            return $user->projects()->where('id', $task->project_id)->exists();
        }

        // Observer cannot update tasks at policy level (permission check is handled in controller)
        // This prevents observers from accessing update routes
        if ($user->isObserver()) {
            return false;
        }

        // Worker cannot update their own tasks (status updates go through different route)
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Task $task): bool
    {
        // Only admins can delete tasks
        return $user->is_admin && $user->projects()->where('id', $task->project_id)->exists();
    }

    /**
     * Determine whether the user can complete the model.
     */
    public function complete(User $user, Task $task): bool
    {
        // Only the assigned worker can complete tasks
        return $user->id === $task->user_id && ! $user->is_admin && ! $user->isObserver();
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Task $task): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Task $task): bool
    {
        return false;
    }
}
