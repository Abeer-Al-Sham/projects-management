<?php

namespace App\Observers;

use App\Models\Project;
use Mews\Purifier\Facades\Purifier;

class ProjectObserver
{
    /**
     * Handle the Project "created" event.
     */
    public function created(Project $project): void
    {
    $project->description = Purifier::clean($project->description);
    }

    /**
     * Handle the Project "updated" event.
     */
    public function updated(Project $project): void
    {
       $project->description = Purifier::clean($project->description);
    }

    /**
     * Handle the Project "deleted" event.
     */
    public function deleted(Project $project): void
    {
        //
    }

    /**
     * Handle the Project "restored" event.
     */
    public function restored(Project $project): void
    {
        //
    }

    /**
     * Handle the Project "force deleted" event.
     */
    public function forceDeleted(Project $project): void
    {
        //
    }
}
