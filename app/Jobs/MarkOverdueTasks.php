<?php

namespace App\Jobs;

use App\Models\Task;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
class MarkOverdueTasks implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
Task::where('status', '!=', 'done')
    ->whereDate('due_date', '<', now()->toDateString())
    ->each(function ($task) {
        $task->status = 'pending';  
        $task->save();
    });}
   
}
