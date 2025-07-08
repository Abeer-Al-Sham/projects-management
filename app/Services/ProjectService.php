<?php

namespace App\Services;

use App\Models\Project;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;


class ProjectService
{
    public function getUserProjects(User $user)
    {
        return $user->projects()->with('team')->withCount('tasks')->get();
    }


    /**
     * Get popular projects based on tasks and comments count, with caching.
     *
     * @return \Illuminate\Support\Collection
     */
    public function getPopularProjects()
    {
        return Cache::remember('popular_projects', now()->addMinutes(10), function () {
            return Project::withCount(['tasks', 'comments'])
                ->orderByDesc('tasks_count')
                ->orderByDesc('comments_count')
                ->take(5)
                ->get();
        });
    }

    public function create(array $data, User $creator)
    {
        return DB::transaction(function () use ($data, $creator) {
            $data['created_by_user_id'] = $creator->id;

            $project = Project::create($data);
            $project->users()->attach($creator->id);

            return $project;
        });
    }

    public function update(Project $project, array $data)
    {
        $project->update($data);
        return $project->refresh();
    }

    public function delete(Project $project): void
    {
        DB::transaction(function () use ($project) {
            $project->users()->detach();
            $project->delete();
        });
    }

    /**
     * Add a team member to the project if he belongs to the same team.
     */
    public function addMemberToProject(int $projectId, int $userId): void
    {
        $project = Project::with('team.users')->findOrFail($projectId);
        $user = User::findOrFail($userId);
        if (! $project->team->users->contains($user)) {
            abort(422, 'User does not belong to the project\'s team.');
        }
        $project->users()->syncWithoutDetaching([$user->id]);
    }

        /**
     * Get cached completed tasks count for a project.
     *
     * @param int $projectId
     * @return int
     */
    public function getCompletedTasksCount(int $projectId): int
    {
        $cacheKey = "completed_tasks_count_project_{$projectId}";

        return Cache::remember($cacheKey, now()->addMinutes(15), function () use ($projectId) {
            return Project::findOrFail($projectId)
                ->tasks()
                ->where('status', 'compldeted')
                ->count();
        });
    }
}
