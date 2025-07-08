<?php

namespace App\Listeners;

use App\Events\TaskAssigned;
use App\Models\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class CreateTaskAssignedNotification
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(TaskAssigned $event): void
    {
        
        $user = $event->assignedUser;
        $task = $event->task;
        Notification::create([
            'user_id' => $user->id,
            'type' => 'task_assigned',
            'data' => json_encode([
                'task_id' => $task->id,
                'task_name' => $task->name,
                'message' => "A new task assigned to you {$task->name}",
            ]),
            'read_at' => null,
        ]);
    }

}
