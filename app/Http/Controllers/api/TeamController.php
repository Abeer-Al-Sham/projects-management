<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Http\Requests\addMember\AddMemberToTeamRequest;
use App\Http\Resources\TeamResource;
use App\Models\Team;
use App\Services\TeamService;
use App\Http\Requests\Team\StoreTeamRequest;
use App\Http\Requests\Team\UpdateTeamRequest;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;

class TeamController extends Controller
{
    use AuthorizesRequests;
    protected $service;

    public function __construct(TeamService $service)
    {
        $this->service = $service;
        $this->middleware('permission:view teams')->only(['index', 'show']);
        $this->middleware('permission:create team')->only('store');
        $this->middleware('permission:update team')->only('update');
        $this->middleware('permission:delete team')->only('destroy');
    }


    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $teams = $this->service->getUserTeams(Auth::user());
        return $this->success([
            'status' => true,
            'data' => TeamResource::collection($teams),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTeamRequest  $request)
    {
        $this->authorize('create', Team::class);

        $team = $this->service->create($request->validated(), Auth::user());
        return $this->success([
            'data' => new TeamResource($team),
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Team $team)
    {
        $this->authorize('view', $team);

        return $this->success([
            'status' => true,
            'data' => new TeamResource($team),
        ]);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTeamRequest $request, Team $team)
    {
        $this->authorize('update', $team);

        $updated = $this->service->update($team, $request->validated());

        return $this->success([
            'status' => true,
            'message' => 'Team updated successfully.',
            'data' => new TeamResource($updated),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Team $team)
    {
        $this->authorize('delete', $team);
        $this->service->delete($team);
        return $this->success([
            'message' => 'Team deleted successfully.',
        ], 200);
    }

 /**
 * Add a user to a team after authorization and validation.
 *
 * @param AddMemberToTeamRequest $request Validated request containing 'user_id'
 * @param Team $team The team instance resolved by Route Model Binding
 * @return JSON response with updated team users
 */
public function addMemberToTeam(AddMemberToTeamRequest $request)
{
       $team = Team::where('name', $request->input('name'))->firstOrFail();
        $this->authorize('addMemberToTeam', $team);
        $userToAdd = User::findOrFail($request->input('user_id'));

        $team = $this->service->addMember($team, $userToAdd);

        return $this->success([
            'message' => "User added to team {$team->name} successfully",
            'team' =>new TeamResource($team->load('users'))
        ]);
}

}
