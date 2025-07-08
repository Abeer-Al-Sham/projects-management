<?php

namespace Tests\Unit\Observers;


use App\Models\Comment;
use Illuminate\Support\Facades\Cache;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class CommentObserverTest extends TestCase
{
   use RefreshDatabase;


protected function setUp(): void
{
  
    parent::setUp();

    Cache::shouldReceive('forget')
        ->withArgs(function ($key) {
            return str_starts_with($key, 'completed_tasks_count_project_') || $key === 'popular_projects';
        })
        ->atLeast()->once()
        ->andReturnTrue();
       
}




   
#[\PHPUnit\Framework\Attributes\Test]
    public function it_cleans_content_and_forgets_cache_on_create()
    {
Cache::shouldReceive('forget')
    ->with('popular_projects')
    ->zeroOrMoreTimes() 
    ->andReturnTrue();

    $dirtyContent = '<script>alert("xss")</script> clean content';
    $comment = Comment::factory()->create([
        'content' => $dirtyContent,
    ]);

    $this->assertStringNotContainsString('<script>', $comment->fresh()->content);
    $this->assertStringContainsString('clean content', $comment->fresh()->content);
    }

#[\PHPUnit\Framework\Attributes\Test]
    public function it_cleans_content_on_update()
    {
        $comment = Comment::factory()->create([
            'content' => 'initial',
        ]);

        $comment->update(['content' => '<img src=x onerror=alert("xss")> valid']);

        $this->assertStringNotContainsString('<img', $comment->fresh()->content);
        $this->assertStringContainsString('valid', $comment->fresh()->content);
    }
}
