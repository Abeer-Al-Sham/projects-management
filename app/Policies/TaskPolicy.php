<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class TaskPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('view tasks');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Task $task): bool
    {
        return $user->can('view tasks') &&
            ($task->project->users->contains($user) || $task->assignedTo?->id === $user->id);
    }
    

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user, Project $project): bool
    {   return $user->hasRole('project_manager') && $user->projects->contains($project);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Task $task): bool
    {
         return ($user->can('update task') && $task->project->users->contains($user)) ||
            ($user->can('update own task') && $task->assigned_to_user_id === $user->id);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Task $task): bool
    {
        return $user->can('delete task') &&
            $task->project->users->contains($user);
    }

  
    /**
     * Determine whether the user can change the status of the task.
     * Only the assigned user or the project manager can do that.
     */
    public function changeStatus(User $user, Task $task, Project $project): bool
    {
    
          $isAssignedUser = $task->assigned_to_user_id === $user->id;
    $isProjectManager = $user->hasRole('project_manager') && $project->users->contains($user);

    return $isAssignedUser || $isProjectManager;
        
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
