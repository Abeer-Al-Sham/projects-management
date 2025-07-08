<?php

namespace Tests\Feature\Queue;

use App\Jobs\SendTaskAssignedNotification;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\WithoutMiddleware;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class TaskQueueTest extends TestCase
{
    use RefreshDatabase;
    use WithoutMiddleware; 
    protected User $user;
    protected string $token;

    protected function setUp(): void
{
    parent::setUp();

  
    $this->seed(\Database\Seeders\RoleSeeder::class);

    $this->user = User::factory()->create();
    $this->token = $this->user->createToken('test-token')->plainTextToken;
}
public function test_it_dispatches_send_task_assigned_notification_job()
{
    Queue::fake();

  $owner = User::factory()->create();
$owner->assignRole('project_manager');

$project = Project::factory()->for($owner, 'creator')->create();
$project->users()->attach($owner->id); 


$owner->load('projects');


$member = User::factory()->create();
$project->users()->attach($member->id);


    $this->actingAs($owner, 'sanctum')
        ->postJson(route('tasks.store'), [
            'project_id' => $project->id,
            'name' => 'Test Task',
            'description' => 'Some description',
            'user_id' => $member->id,
        ])
        ->assertOk();

    Queue::assertPushed(SendTaskAssignedNotification::class);
}
}
