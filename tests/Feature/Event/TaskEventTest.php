<?php

namespace Tests\Feature\Event;

use App\Events\TaskAssigned;
use App\Models\Task;
use App\Models\User;
use Illuminate\Support\Facades\Event;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class TaskEventTest extends TestCase
{
  use RefreshDatabase;

    public function test_it_dispatches_task_assigned_event()
    {
    
        Event::fake();

   
        $task = Task::factory()->create();
        $user= User::factory()->create();
        event(new TaskAssigned($task,$user));

     
        Event::assertDispatched(TaskAssigned::class, function ($event) use ($task) {
            return $event->task->id === $task->id;
        });
    }
}
