<?php

namespace App\Listeners;

use App\Events\CommentCreated;
use App\Models\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendCommentNotification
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
    public function handle(CommentCreated $event): void
    {
          $comment = $event->comment;
        $commentable = $comment->commentable;
               $notifiableUsers = collect();

        if ($commentable instanceof \App\Models\Project) {
            
            $notifiableUsers->push($commentable->creator);
            $notifiableUsers = $notifiableUsers->merge($commentable->team->users);
        } 
        
        elseif ($commentable instanceof \App\Models\Task) {
        
            $notifiableUsers->push($commentable->assignedTo);
            $notifiableUsers->push($commentable->project->creator);
        }

        $notifiableUsers = $notifiableUsers->unique('id')->filter(function ($user) use ($comment) {
            return $user->id !== $comment->user_id;
        });

   
        foreach ($notifiableUsers as $user) {
            Notification::create([
                'user_id' => $user->id,
                'type' => 'comment_created',
                'data' => [
                    'comment_id' => $comment->id,
                    'comment_content' => $comment->content,
                    'commentable_type' => get_class($commentable),
                    'commentable_id' => $commentable->id,
                ],
                'read_at' => null,
            ]);
        }
    }
}
