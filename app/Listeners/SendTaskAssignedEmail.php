<?php

namespace App\Listeners;

use App\Events\TaskAssigned;
use App\Jobs\SendTaskAssignedNotification;
use App\Notifications\TaskAssignedNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendTaskAssignedEmail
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
 
    public function handle(TaskAssigned $event)
    {
        $user = $event->assignedUser;
        $task = $event->task;
        SendTaskAssignedNotification::dispatch($task, $user);
    }
}
