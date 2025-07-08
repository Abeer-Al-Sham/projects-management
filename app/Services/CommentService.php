<?php

namespace App\Services;

use App\Events\CommentCreated as EventsCommentCreated;
use App\Models\Comment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\CommentCreated;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;


class CommentService
{

    /**
     * Get comments related to a given model (project or task).
     * Supports eager loading to reduce queries.
     *
     * @param string $commentableType Fully qualified class name of the related model
     * @param int $commentableId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getComments(string $commentableType, int $commentableId)
    {
        /** @var \Illuminate\Database\Eloquent\Model $commentable */
        $commentable = $commentableType::findOrFail($commentableId);

        return $commentable->comments()->with('user')->latest()->get();
    }

    /**
     * Create a new comment for a project or task.
     * Sends notification email after creation.
     *
     * @param array $data
     * @return Comment
     */
public function create(array $data): Comment
{
    $userId = Auth::id();

    if (!$userId) {
        throw new \RuntimeException('User must be authenticated to create a comment.');
    }

    /** @var Model $commentable */
    $commentable = $data['commentable_type']::findOrFail($data['commentable_id']);
    $comment = $commentable->comments()->create([
        'user_id' => $userId,
        'content' => $data['content'],
    ]);

    event(new EventsCommentCreated($comment));

    return $comment;
}


    
    /**
     * Update the content of an existing comment.
     *
     * @param Comment $comment
     * @param array $data
     * @return Comment
     */
    public function update(Comment $comment, array $data): Comment
    {
        $comment->update([
            'content' => $data['content'],
        ]);

        return $comment;
    }


     /**
     * Delete the given comment.
     *
     * @param Comment $comment
     * @return void
     */
     public function delete(Comment $comment): void
    {
        $comment->delete();
    }

}
