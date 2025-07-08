<?php

namespace App\Policies;

use App\Models\Attachment;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class AttachmentPolicy
{
    /**
     * Determine whether the user can view any models.
     * User can view attachments if:
     *  - Has 'view projects' permission, or
     *  - Has 'view assigned tasks' permission and owns the related task.
     */
    public function viewAny(User $user): bool
    {
     return $user->can('view projects') || $user->can('view tasks') || $user->can('view comment');
    }

  
    /**
     * Determine whether the user can view the attachment.
     * Access depends on the attachable type (Project, Task, Comment).
     */
    public function view(User $user, Attachment $attachment): bool
    {
         $attachable = $attachment->attachable;

        if ($attachable instanceof \App\Models\Project) {
            return $user->can('view projects');
        }

        if ($attachable instanceof \App\Models\Task) {
            return $user->can('view tasks') && $attachable->assignedTo === $user->id;
        }

        if ($attachable instanceof \App\Models\Comment) {
            return $user->can('view comment') && $attachable->user_id === $user->id;
        }
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
      return $user->can('upload attachment');
    }


    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Attachment $attachment): bool
    {
        return $user->id === $attachment->uploader?->id || $user->hasRole('admin')||$user->hasRole('project_manager');
    }

     /**
     * Determine whether the user can download the attachment.
     */
    public function download(User $user, Attachment $attachment): bool
        {
            $attachable = $attachment->attachable;

            if ($attachable instanceof \App\Models\Project) {
                return $user->can('download attachment');
            }

            if ($attachable instanceof \App\Models\Task) {
                return $user->can('download attachment') && $attachable->assignedTo === $user->id;
            }

            if ($attachable instanceof \App\Models\Comment) {
                return $user->can('download attachment') && $attachable->user_id === $user->id;
            }

            return false;
        }
    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Attachment $attachment): bool
    {
        return $user->hasRole('admin')||$user->hasRole('project_manager');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Attachment $attachment): bool
    {
        return false;
    }
}
