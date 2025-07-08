<?php

namespace Database\Factories;

use App\Models\Comment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Comment>
 */
class CommentFactory extends Factory {
    protected $model = Comment::class;

    public function definition(): array
    {
        return [
        'user_id' => \App\Models\User::factory(),
        'commentable_type' => \App\Models\Task::class, // مثال: اربطها على مهمة
        'commentable_id' => \App\Models\Task::factory(),
        'content' => $this->faker->paragraph,
        ];
    }
}
