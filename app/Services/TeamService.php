<?php

namespace App\Services;

use App\Models\Team;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;


class TeamService
{

    /**
     * Get all teams for a user.
     */
    public function getUserTeams(User $user)
    {
        return $user->teams()->with('owner')->get();
    }

    /**
     * Create a new team and attach creator.
     */
    public function create(array $data, User $creator): Team
    {
        return DB::transaction(function () use ($data, $creator) {
            $data['owner_id'] = $creator->id;
            $team = Team::create($data);
            $team->users()->attach($creator->id);
            return $team;
        });
    }

    /**
     * Update an existing team.
     */

    public function update(Team $team, array $data)
    {
        $team->update($data);
        return $team->refresh();
    }

    /**
     * Delete a team.
     */
    public function delete(Team $team): void
    {
        DB::transaction(function () use ($team) {
            $team->users()->detach();
            $team->delete();
        });
    }
    /**
     * Add a user to a team safely using transaction
     */
    public function addMember(Team $team, User $userToAdd): Team
    {
        return DB::transaction(function () use ($team, $userToAdd) {
            if (!$team->users()->where('user_id', $userToAdd->id)->exists()) {
                $team->users()->attach($userToAdd->id);
            }
            $team->load('users');

            return $team;
        });
    }

}
