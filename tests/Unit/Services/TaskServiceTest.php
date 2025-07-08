<?php

namespace Tests\Unit\Services;

use App\Models\Task;
use App\Models\User;
use App\Services\TaskService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskServiceTest extends TestCase
{   use RefreshDatabase;
        protected TaskService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = new TaskService();
    }

    
#[\PHPUnit\Framework\Attributes\Test]
    public function it_does_not_update_status_if_same()
    {
        $task = Task::factory()->create(['status' => 'pending']);

        $result = $this->service->changeStatus($task, 'pending');

        $this->assertEquals('pending', $result->status);
        $this->assertFalse($task->isDirty('status')); // لم يتغير
    }

#[\PHPUnit\Framework\Attributes\Test]
    public function it_updates_status_if_different()
    {
        $user = User::factory()->create();
        $task = Task::factory()->create([
            'status' => 'pending',
            'assigned_to_user_id' => $user->id,
        ]);

        $result = $this->service->changeStatus($task, 'done');

        $this->assertEquals('done', $result->status);
        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'status' => 'done',
        ]);
        $this->assertTrue($result->relationLoaded('assignedTo'));
    }
}
