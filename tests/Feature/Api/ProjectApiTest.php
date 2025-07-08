<?php

namespace Tests\Feature\Api;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\WithoutMiddleware;
use Tests\TestCase;

class ProjectApiTest extends TestCase
{
  
use WithoutMiddleware; 
      use RefreshDatabase;

    protected User $user;
    protected string $token;

    protected function setUp(): void
    {


        parent::setUp();
 

        $this->user = User::factory()->create();

        $this->token = $this->user->createToken('test-token')->plainTextToken;
    }

    /**
     * Helper to set auth headers.
     */
    protected function headers(): array
    {
        return [
            'Authorization' => "Bearer {$this->token}",
            'Accept' => 'application/json',
        ];
    }

    public function test_user_can_view_their_projects_list()
    {
        // إنشاء مشاريع مرتبطة بالمستخدم
        Project::factory()->count(3)->create([
            'created_by_user_id' => $this->user->id, // نفترض أن هناك owner_id 
        ]);

        $response = $this->getJson(route('projects.index'), $this->headers());

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'name', 'description', 'created_at', 'updated_at'] // تأكد من بناء JSON الصحيح
                ]
            ]);
    }

   
    public function test_user_can_create_project()
    {
        $payload = [
            'name' => 'New Project',
            'description' => 'Project description',
            // اضافة حقول إضافية مطلوبة في StoreProjectRequest
        ];

        $response = $this->postJson(route('projects.store'), $payload, $this->headers());

        $response->assertStatus(201)
            ->assertJsonFragment([
                'name' => 'New Project',
            ]);

        $this->assertDatabaseHas('projects', ['name' => 'New Project']);
    }

     
    public function test_user_can_view_specific_project()
    {
        $project = Project::factory()->create([
            'created_by_user_id' => $this->user->id,
        ]);

        $response = $this->getJson(route('projects.show', $project->id), $this->headers());

        $response->assertStatus(200)
            ->assertJsonFragment([
                'id' => $project->id,
                'name' => $project->name,
            ]);
    }

    
    public function test_user_can_update_project()
    {
        $project = Project::factory()->create([
            'created_by_user_id' => $this->user->id,
        ]);

        $payload = [
            'name' => 'Updated Project Name',
            'description' => 'Updated description',
            // إضافة حقول مطلوبة أخرى
        ];

        $response = $this->putJson(route('projects.update', $project->id), $payload, $this->headers());

        $response->assertStatus(200)
            ->assertJsonFragment([
                'name' => 'Updated Project Name',
            ]);

        $this->assertDatabaseHas('projects', [
            'id' => $project->id,
            'name' => 'Updated Project Name',
        ]);
    }

 
    public function test_user_can_delete_project()
    {
        $project = Project::factory()->create([
            'created_by_user_id' => $this->user->id,
        ]);

        $response = $this->deleteJson(route('projects.destroy', $project->id), [], $this->headers());

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Project deleted successfully.',
            ]);

        $this->assertDatabaseMissing('projects', ['id' => $project->id]);
    }

    
    public function test_user_can_assign_member_to_project()
    {
        $project = Project::factory()->create([
            'created_by_user_id' => $this->user->id,
        ]);

        $newMember = User::factory()->create();

        $payload = [
            'project_id' => $project->id,
            'user_id' => $newMember->id,
        ];

        $response = $this->postJson(route('projects.assignMember'), $payload, $this->headers());

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Member assigned to project successfully.'
            ]);

        // تحقق أن العضو تم إضافته (اعتمادًا على طريقة إضافة العضو لديك)
        $this->assertTrue($project->members()->where('user_id', $newMember->id)->exists());
    }

 
    public function test_user_can_get_completed_tasks_count_for_project()
    {
        $project = Project::factory()->create([
            'created_by_user_id' => $this->user->id,
        ]);

        // افترض أن لديك طريقة لعمل بعض المهام المكتملة ضمن المشروع

        $response = $this->getJson(route('projects.completedTasksCount', $project->id), $this->headers());

        $response->assertStatus(200)
            ->assertJsonStructure([
                'project_id',
                'completed_tasks_count',
            ]);
    }
    
}
