<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\Response;

class RolePolicy
{
    /**
     * Determine whether the user can assign roles to other users.
     */
    public function assignTeamCreatorRole(User $authUser)
    {
        return $authUser->hasRole('admin');
    }

        /**
      * Determine whether the user is a
         * team manager to assign project manger role
         * admin
       */   
      public function assignProjectManager(User $authUser)
        {
            return $authUser->hasRole('admin') || $authUser->hasPermissionTo('assign project manager');
        }
}
