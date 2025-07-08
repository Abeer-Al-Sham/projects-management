<?php

namespace App\Http\Controllers;

use App\Http\Requests\Role\RoleRequest;
use App\Models\Team;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class RoleController extends Controller
{
        use AuthorizesRequests;
    /**
     * Give permission to be a project manger.
     */
    public function giveManagerTasksRole(RoleRequest $request, User $user)
    {
      $userId = $request->input('user_id');
          $teamId = $request->input('team_id'); 
           $team = Team::find($teamId);
    $user = User::find($userId);
        $this->authorize('assignProjectManager', $user);
         $team->users()->syncWithoutDetaching([$user->id]);
        $user->syncRoles('project_manager');
        
        return $this->success(['message' => $user->name .' become a project manager of '.$team->name], 200);
    }


     /**
     * Give permission to be a Team creator.
     */
    public function giveTeamCreatorRole(Request $request, User $user)
    {
    $userId = $request->input('user_id');
    $user = User::find($userId);
        $this->authorize('assignTeamCreatorRole', $user);
        $user->syncRoles(['team_owner']);
        return $this->success(['message' => $user->name .' become a team creator'], 200);
    }




}
