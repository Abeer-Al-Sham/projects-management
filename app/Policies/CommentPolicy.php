<?php

namespace App\Policies;

use App\Models\Comment;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CommentPolicy
{

 /**
     * Determine if the user can view any comment.
     * User can view comments if:
     * - Has 'view projects' permission, or
     * - Has 'view assigned tasks' permission and is assigned to the task related to the comment.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('view projects') || $user->can('view assigned tasks');
    }


    /**
     * Determine if the user can view a specific comment.
     * Assuming comment belongs to task or project.
     */
    public function view(User $user, Comment $comment): bool
    {
        $commentable = $comment->commentable; // polymorphic relation (Task or Project)

        if ($commentable instanceof \App\Models\Project) {
            return $user->can('view projects');
        }

        if ($commentable instanceof \App\Models\Task) {
            return $user->can('view assigned tasks') && 
                   $commentable->assigned_to === $user->id;
        }

        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can('comment');
    }

    /**
     * Determine if the user can update a comment.
     * Only the comment author can update comments.
     */
    public function update(User $user, Comment $comment): bool
    {
        return $user->id === $comment->user_id && $user->can('comment');
    }

  /**
     * Determine if the user can delete a comment.
     * The comment author or users with manage projects/tasks permissions can delete.
     */
    public function delete(User $user, Comment $comment): bool
    {
        if ($user->id === $comment->user_id) {
            return $user->can('comment');
        }

        $commentable = $comment->commentable;

        if ($commentable instanceof \App\Models\Project) {
            return $user->can('manage projects');
        }

        if ($commentable instanceof \App\Models\Task) {
            return $user->can('manage tasks') || $user->can('assign tasks');
        }

        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Comment $comment): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Comment $comment): bool
    {
        return false;
    }
}
