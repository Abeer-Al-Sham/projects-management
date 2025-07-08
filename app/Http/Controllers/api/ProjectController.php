<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Http\Requests\addMember\AssignMemberToProjectRequest;
use App\Http\Requests\Project\StoreProjectRequest;
use App\Http\Requests\Project\UpdateProjectRequest;
use App\Http\Resources\ProjectResource;
use App\Models\Project;
use App\Services\ProjectService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    use AuthorizesRequests;

    protected ProjectService $service;

    public function __construct(ProjectService $service)
    {
        $this->service = $service;

        // Apply permission middleware for each action
        $this->middleware('permission:view projects')->only(['index', 'show']);
        $this->middleware('permission:create project')->only('store');
        $this->middleware('permission:update project')->only('update');
        $this->middleware('permission:delete project')->only('destroy');
    }

    /**
     * Display a listing of projects related to the authenticated user.
     */
    public function index()
    {
        $projects = $this->service->getUserProjects(Auth::user());

        return $this->success(ProjectResource::collection($projects));
    }

    /**
     * Display a listing of top popular projects.
     */
    public function popularProjects()
    {
        $projects = $this->service->getPopularProjects();

        return $this->success(ProjectResource::collection($projects));
    }

    /**
     * Store a newly created project.
     */
    public function store(StoreProjectRequest $request)
    {
        $this->authorize('create', Project::class);

        $project = $this->service->create($request->validated(), Auth::user());

        return $this->success(new ProjectResource($project), 201);
    }

    /**
     * Display the specified project with details.
     */
    public function show(Project $project)
    {
        $this->authorize('view', $project);

        return $this->success(new ProjectResource($project));
    }

    /**
     * Update the specified project.
     */
    public function update(UpdateProjectRequest $request, Project $project)
    {
        $this->authorize('update', $project);

        $this->service->update($project, $request->validated());

        return $this->success(new ProjectResource($project));
    }

    /**
     * Remove the specified project from storage.
     */
    public function destroy(Project $project)
    {
        $this->authorize('delete', $project);

        $this->service->delete($project);

        return $this->success([
            'message' => 'Project deleted successfully.'
        ]);
    }

    /**
     * Assign a user to the project as a member.
     */
    public function assignMemberToProject(AssignMemberToProjectRequest $request)
    {
        $data = $request->validated();

        $project = Project::findOrFail($data['project_id']);

        $this->authorize('assignMember', $project);

        $this->service->addMemberToProject($project->id, $data['user_id']);

        return $this->success([
            'message' => 'Member assigned to project successfully.'
        ]);
    }

    /**
     * Get number of completed tasks in a specific project.
     */
    public function completedTasksCount($projectId)
    {
        $count = $this->service->getCompletedTasksCount($projectId);

        return $this->success([
            'project_id' => $projectId,
            'completed_tasks_count' => $count,
        ]);
    }
}
