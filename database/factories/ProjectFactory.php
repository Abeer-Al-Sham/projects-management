<?php

namespace Database\Factories;

use App\Models\Project;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Project>
 */
class ProjectFactory extends Factory
{

        protected $model = Project::class;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
                    'name' => $this->faker->words(3, true),
            'description' => $this->faker->paragraph,
            'status' => 'in_progress',
            'due_date' => now()->addDays(rand(7, 30)),

            // Relationships
            'team_id' => Team::factory(),
     'created_by_user_id' => User::factory(),
        ];
    }

    
    /**
     * Attach a specific team to the project (optional helper).
     */
    public function forTeam(Team $team): static
    {
        return $this->state([
            'team_id' => $team->id,
        ]);
    }

    /**
     * Attach a specific creator to the project (optional helper).
     */
    public function createdBy(User $user): static
    {
        return $this->state([
            'created_by_user_id' => $user->id,
        ]);
    }
}
