<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;
use Illuminate\Auth\Access\Response;
use Illuminate\Support\Facades\Log;

class ProjectPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('view projects') || 
               $user->teams()->exists();
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Project $project): bool
    {
        return $user->hasRole('admin')
            ||  $user->can('view projects') 
            || $project->users->contains($user)
            || $project->team->users->contains($user);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool{
        return $user->hasRole('admin')
            || $user->hasRole('team_owner')
            || $user->hasRole('project_manager');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Project $project): bool
    {
        return $user->hasRole('admin')
            || $project->team->owner_id === $user->id
            || ($user->hasRole('project_manager') && $project->users->contains($user));
    }

    public function assignMember(User $user, Project $project): bool
{        

    return  $user->id === $project->created_by_user_id;

}

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Project $project): bool
    {
        return $this->update($user, $project);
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
