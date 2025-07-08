<?php

namespace App\Listeners;

use App\Events\CommentCreated;
use App\Mail\CommentCreated as MailCommentCreated;
use App\Mail\CommentCreatedMail;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class SendCommentCreatedEmail
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(CommentCreated $event)
    {
        $commentable = $event->comment->commentable;

        if ($commentable instanceof Task && $commentable->assignedTo) {
            Mail::to($commentable->assignedTo->email)->send(new CommentCreatedMail($event->comment));
        }

        if ($commentable instanceof Project && $commentable->users->isNotEmpty()) {
            foreach ($commentable->users as $user) {
                Mail::to($user->email)->send(new CommentCreatedMail($event->comment));
            }
        }
    }
    
}
