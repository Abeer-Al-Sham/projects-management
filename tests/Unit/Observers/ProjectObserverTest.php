<?php

namespace Tests\Unit\Observers;

use App\Models\Project;
use App\Observers\ProjectObserver;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mews\Purifier\Facades\Purifier;
use Mockery;
use Tests\TestCase;

class ProjectObserverTest extends TestCase
{

    use RefreshDatabase;

    protected ProjectObserver $observer;

    protected function setUp(): void
    {
        parent::setUp();

        $this->observer = new ProjectObserver();
    }

 #[\PHPUnit\Framework\Attributes\Test]
    public function it_cleans_description_on_project_creation()
    {
        $dirty = '<script>alert("xss")</script> Clean text.';
        $clean = 'Clean text.';

        Purifier::shouldReceive('clean')
            ->once()
            ->with($dirty)
            ->andReturn($clean);

        $project = new Project(['description' => $dirty]);

        $this->observer->created($project);

        $this->assertEquals($clean, $project->description);
    }

#[\PHPUnit\Framework\Attributes\Test]
    public function it_cleans_description_on_project_update()
    {
        $dirty = '<img src="x" onerror="hack()">';
        $clean = 'Clean image.';

        Purifier::shouldReceive('clean')
            ->once()
            ->with($dirty)
            ->andReturn($clean);

        $project = new Project(['description' => $dirty]);

        $this->observer->updated($project);

        $this->assertEquals($clean, $project->description);
    }
}
