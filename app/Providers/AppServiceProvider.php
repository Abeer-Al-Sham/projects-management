<?php

namespace App\Providers;

use App\Events\CommentCreated;
use App\Listeners\SendCommentCreatedEmail;
use App\Listeners\SendCommentNotification;
use App\Models\Attachment;
use App\Models\Comment;
use App\Models\Project;
use App\Models\Task;
use App\Observers\AttachmentObserver;
use App\Observers\CommentObserver;
use App\Observers\ProjectObserver;
use App\Policies\ProjectPolicy;
use App\Policies\TaskPolicy;
use App\Observers\TaskObserver;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Database\Eloquent\Relations\Relation;
class AppServiceProvider extends ServiceProvider
{
 protected $policies = [
        \App\Models\User::class => \App\Policies\RolePolicy::class,
          Project::class => ProjectPolicy::class,
              Task::class => TaskPolicy::class,
    ];
    protected $listen = [
    \App\Events\TaskAssigned::class => [
        \App\Listeners\SendTaskAssignedEmail::class,
        \App\Listeners\CreateTaskAssignedNotification::class,
            \App\Events\CommentCreated::class => [
        \App\Listeners\SendCommentNotification::class,
        
    ],
        CommentCreated::class => [
        SendCommentCreatedEmail::class,
        SendCommentNotification::class,]
]];

    /**
     * Register any application services.
     */
    public function register(): void
    {
        
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
           $this->registerPolicies(); 
           Comment::observe(CommentObserver::class);
           Project::observe(ProjectObserver::class);
             Task::observe(TaskObserver::class);
        Attachment::observe(AttachmentObserver::class);

    }
}
