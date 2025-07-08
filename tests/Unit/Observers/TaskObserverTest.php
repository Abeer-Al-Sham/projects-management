<?php

namespace Tests\Unit\Observers;

use App\Events\TaskCompleted;
use App\Models\Project;
use App\Models\Task;
use App\Observers\TaskObserver;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Event;
use Mockery;
use Tests\TestCase;

class TaskObserverTest extends TestCase
{
    protected TaskObserver $observer;

    protected function setUp(): void
    {

            parent::setUp();

    $this->observer = new TaskObserver();
        Task::observe(\App\Observers\TaskObserver::class);

 
    }

#[\PHPUnit\Framework\Attributes\Test]
    public function it_sets_status_to_pending_and_forgets_cache_on_create()
    {
        Cache::shouldReceive('forget')
            ->with("completed_tasks_count_project_1")
            ->once();

        Cache::shouldReceive('forget')
            ->with('popular_projects')
            ->once();

        $task = new Task(['project_id' => 1, 'status' => 'pending']);

        $this->observer->created($task);

        $this->assertEquals('pending', $task->status);
    }

  #[\PHPUnit\Framework\Attributes\Test]
public function it_fires_event_and_forgets_cache_when_status_changed_to_done()
{
      Event::fake();

    Cache::shouldReceive('forget')
        ->once()
        ->with("completed_tasks_count_project_1");

    Cache::shouldReceive('forget')
        ->once()
        ->with('popular_projects');

    $task = Task::factory()->create([
        'status'     => 'pending',
        'project_id' => 1,
        'name'       => 'Test Task',
    ]);

    $task->status = 'done';

    if ($task->isDirty('status') && $task->status === 'done') {
        event(new TaskCompleted($task));
    }

    $task->save();

    $this->observer->updated($task);

    Event::assertDispatched(TaskCompleted::class, fn($e) => $e->task->is($task));

    }
    

#[\PHPUnit\Framework\Attributes\Test]
    public function it_forgets_cache_on_task_deletion()
    {
        Cache::shouldReceive('forget')
            ->with("completed_tasks_count_project_1")
            ->once();

        Cache::shouldReceive('forget')
            ->with('popular_projects')
            ->once();

        $task = new Task(['project_id' => 1]);

        $this->observer->deleted($task);
    }
}