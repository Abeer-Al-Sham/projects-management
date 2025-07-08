<?php

namespace App\Observers;

use App\Events\TaskCompleted;
use App\Models\Task;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class TaskObserver
{
     /**
     * Handle the Task "created" event.
     * Automatically sets default status and invalidates related cache.
     */
    public function created(Task $task): void
    {
        if (empty($task->status)) {
            $task->status = 'pending';
        }

        $this->invalidateProjectCaches($task);
    }

     /**
     * Handle the Task "updating" event.
     * Fires TaskCompleted event if status changing to done.
     */
    public function updating(Task $task): void
    {   Log::info('UPDATING', ['old' => $task->getOriginal('status'), 'new' => $task->status]);

        if ($task->isDirty('status') && $task->status === 'done') {
            event(new TaskCompleted($task));
        }
    }

    /**
     * Handle the Task "updated" event.
     * Invalidates project-related caches.
     */
    public function updated(Task $task): void
    {
        $this->invalidateProjectCaches($task);
    }



    /**
     * Handle the Task "deleted" event.
     * Invalidates completed task count cache for the project.
     */
    public function deleted(Task $task): void
    {
        $this->invalidateProjectCaches($task);
    }

    /**
     * Helper to clear all project-related caches.
     */
    protected function invalidateProjectCaches(Task $task): void
    {
        if ($task->project_id) {
            Cache::forget("completed_tasks_count_project_{$task->project_id}");
            Cache::forget('popular_projects');
        }
    }

    /**
     * Handle the Task "restored" event.
     */
    public function restored(Task $task): void
    {
        //
    }

    /**
     * Handle the Task "force deleted" event.
     */
    public function forceDeleted(Task $task): void
    {
        //
    }
}
