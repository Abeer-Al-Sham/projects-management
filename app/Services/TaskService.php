<?php

namespace App\Services;

use App\Events\TaskAssigned;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Mail\TaskAssignedMail;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;


class TaskService
{
  

/**
 * Get paginated list of tasks with optional filters and comment count.
 */
public function getPaginatedTasks()
{
    return Task::query()
        ->with(['project:id,name', 'assignedTo:id,name']) 
        ->withCount('comments') 
        ->latest() 
        ->paginate(10);
}

/**
 * Create a new task and optionally assign it to a user.
 *
 * @param int $projectId
 * @param array $data
 * @return Task
 *
 * @throws \Illuminate\Validation\ValidationException
 */
public function createTask(int $projectId, array $data): Task
{
    return DB::transaction(function () use ($projectId, $data) {
        $project = Project::with(['team', 'team.users'])->findOrFail($projectId);

        if (! $project->team) {
            throw ValidationException::withMessages([
                'project_id' => 'This project does not have a team assigned.',
            ]);
        }
        $assignedTo = null;
        if (! empty($data['assigned_to_user_id'])) {
            $assignedTo = User::findOrFail($data['assigned_to_user_id']);

            if (! $project->team->users->contains($assignedTo)) {
                throw ValidationException::withMessages([
                    'assigned_to_user_id' => 'This user is not a member of the project team.',
                ]);
            }
        }
        $task = $project->tasks()->create([
            'name'                => $data['name'],
            'description'         => $data['description'] ?? null,
            'status'              => $data['status'] ?? 'pending',
            'priority'            => $data['priority'] ?? 'medium',
            'due_date'            => $data['due_date'] ?? null,
            'assigned_to_user_id' => $assignedTo?->id,
            'created_by'          => Auth::id(),
        ]);

        if ($assignedTo && $task->wasRecentlyCreated) {
            event(new TaskAssigned($task, $assignedTo));
        }
    return $task;

    });

    
}


    /**
     * Get projects with tasks overdue using whereHas.
     */
    public function getProjectsWithOverdueTasks()
    {
        return Project::whereHas('tasks', function ($q) {
            $q->overdue();
        })
            ->withCount('tasks')
            ->with(['team:id,name', 'owner:id,name'])
            ->get();
    }

    /**
     * Update a task.
     */
    public function update(Task $task, array $data): Task
    {
        $task->fill($data);

        if ($task->isDirty()) {
            $task->save();

            $task->load(['assignedTo:id,name']);
        }

        return $task;
    }

    /**
     * Delete a task.
     */
    public function delete(Task $task): void
    {
        $task->delete();
    }

    /**
     * Change the status of a task.
     */
    public function changeStatus(Task $task, string $status): Task
    {
        if ($task->status === $status) {
            return $task; 
        }

        $task->status = $status;

        if ($task->isDirty('status')) {
            $task->save();
            $task->load(['assignedTo:id,name']);
        }

        return $task;
    }
}
