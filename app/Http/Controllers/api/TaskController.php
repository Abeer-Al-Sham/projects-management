<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Task\StoreStatusRequest;
use App\Http\Requests\Task\StoreTaskRequest;
use App\Http\Requests\Task\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Services\TaskService;
use Illuminate\Foundation\Auth\Access\Authorizable;

class TaskController extends Controller
{
     use Authorizable;
     protected $service;

    public function __construct(TaskService $service)
    {
        $this->service = $service;
        $this->middleware('permission:view tasks')->only('index', 'show');
        $this->middleware('permission:create task')->only('store');
        $this->middleware('permission:update task|update own task')->only('update');
        $this->middleware('permission:delete task')->only('destroy');

    }

      /**
     * Display a listing of the resource.
     */
public function index()
{
 $tasks = $this->service->getPaginatedTasks();
     return $this->success([
            'status' => true,
            'data' => TaskResource::collection($tasks),
        ]);
}
/**
 * Store a newly created task and assign it to a user.
 */
public function store(StoreTaskRequest $request)
{
       $project = Project::findOrFail($request->project_id);

    $this->authorize('create', [Task::class, $project]);

    $task = $this->service->createTask($request->project_id, $request->validated());

    return $this->success([
  'status' => true,
            'data' => new TaskResource($task)],201
);
}


    /**
     * Display the specified resource.
     */
     public function show(Task $task)
    {
        $this->authorize('view', $task);

        return TaskResource::make($task);
    }

/**
 * Update the specified task.
 */
public function update(UpdateTaskRequest $request, Project $project, Task $task)
{
    $this->authorize('update', [$task, $project]);

    $updated = $this->service->update($task, $request->validated());

    return $this->success(new TaskResource($updated), 'Task updated successfully.');
}

/**
 * Remove the specified task.
 */
public function destroy(Project $project, Task $task)
{
    $this->authorize('delete', [$task, $project]);

    $this->service->delete($task);

    return $this->success(null, 'Task deleted successfully.');
}
/**
 * Change the task status.
 */
public function changeStatus(StoreStatusRequest $request, Project $project, Task $task)
{
    $this->authorize('changeStatus', [$task, $project]);

    $status = $request->input('status');

    $task = $this->service->changeStatus($task, $status);

    return $this->success(new TaskResource($task), 'Task status updated.');
}


}
