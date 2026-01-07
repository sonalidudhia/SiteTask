<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\TaskAttachment;
use App\Models\User;

class AttachmentPolicy
{
    /**
     * Determine whether the user can view the attachment.
     */
    public function view(User $user, TaskAttachment $attachment): bool
    {
        $task = $attachment->task;

        // Admin can view attachments on any task in their projects
        if ($user->is_admin) {
            return $user->projects()->where('id', $task->project_id)->exists();
        }

        // Observer can view attachments on any task (global read-only access)
        if ($user->isObserver()) {
            return true;
        }

        // Worker can view attachments only on their assigned tasks
        return $user->id === $task->user_id;
    }

    /**
     * Determine whether the user can create attachments.
     */
    public function create(User $user, ?TaskAttachment $attachment = null): bool
    {
        // Only workers assigned to a task can upload attachments
        // Admins and observers cannot upload
        return ! $user->is_admin && ! $user->isObserver();
    }

    /**
     * Determine whether the user can delete the attachment.
     */
    public function delete(User $user, TaskAttachment $attachment): bool
    {
        $task = $attachment->task;

        // Only the assigned worker can delete attachments
        // Admin and observer cannot delete
        return $user->id === $task->user_id && ! $user->is_admin && ! $user->isObserver();
    }

    /**
     * Determine whether the user can download the attachment.
     */
    public function download(User $user, TaskAttachment $attachment): bool
    {
        // Same as view - if you can view it, you can download it
        return $this->view($user, $attachment);
    }
}
