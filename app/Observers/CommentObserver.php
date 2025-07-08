<?php

namespace App\Observers;

use App\Models\Comment;
use Illuminate\Support\Facades\Cache;
use Mews\Purifier\Facades\Purifier;


class CommentObserver
{
    /**
     * Handle the Comment "creating" event.
     * Clean content before saving a new comment.
     */
    public function creating(Comment $comment): void
    {
        $comment->content = Purifier::clean($comment->content,[
                  'HTML.Allowed' => 'p,b,a[href],i,em,strong,ul,li,ol', ]);
    }

    /**
     * Handle the Comment "updating" event.
     * Clean content before updating the comment.
     */
    public function updating(Comment $comment): void
    {
         $comment->content = Purifier::clean($comment->content, [
            'HTML.Allowed' => 'p,b,a[href],i,em,strong,ul,li,ol', ]);
    }

    /**
     * Handle the Comment "created" event.
     * Forget cache after comment is created.
     */
    public function created(Comment $comment): void
    {
            $comment->content = clean($comment->content);
        Cache::forget('popular_projects');
    }

    /**
     * Handle the Comment "updated" event.
     * Forget cache after comment is updated.
     */
    public function updated(Comment $comment): void
    {
        Cache::forget('popular_projects');
    }

    /**
     * Handle the Comment "deleted" event.
     */
    public function deleted(Comment $comment): void
    {
        //
    }

    /**
     * Handle the Comment "restored" event.
     */
    public function restored(Comment $comment): void
    {
        //
    }

    /**
     * Handle the Comment "force deleted" event.
     */
    public function forceDeleted(Comment $comment): void
    {
        //
    }
}
