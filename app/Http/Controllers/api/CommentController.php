<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Comment\StoreCommentRequest;
use App\Http\Requests\Comment\UpdateCommentRequest;
use App\Http\Resources\CommentResource;
use App\Models\Comment;
use App\Services\CommentService;
use Illuminate\Foundation\Auth\Access\Authorizable;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    use Authorizable;
    protected $service;

    public function __construct(CommentService $service)
    {
        $this->service = $service;
    }

    /**
     * Display a listing of the resource.
     */
    public function index($commentable_type, $commentable_id)
    {
        $type = match (strtolower($commentable_type)) {
            'project' => \App\Models\Project::class,
            'task' => \App\Models\Task::class,
            default => abort(404, 'Invalid commentable type'),
        };

         $this->authorize('viewAny', [Comment::class, $type]);
        $comments = $this->service->getComments($type, $commentable_id);

        return $this->success([
            'status' => true,
            'data' => CommentResource::collection($comments),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCommentRequest $request)
    {
         $this->authorize('create', Comment::class);
        $comment = $this->service->create($request->validated());

        // To isolate the issue, we return minimal JSON
        return $this->success([
            'status' => true,
            'message' => 'Comment created successfully.',
            'data' => new CommentResource($comment),
        ], 201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCommentRequest $request, Comment $comment)
    {
        $this->authorize('update', $comment);
        $updatedComment = $this->service->update($comment, $request->validated());

        return $this->success([
            'status' => true,
            'message' => 'Comment updated successfully.',
            'data' => new CommentResource($updatedComment),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Comment $comment)
    {
        $this->authorize('delete', $comment);
        $this->service->delete($comment);

        return $this->success([
            'status' => true,
            'message' => 'Comment deleted successfully.',
        ]);
    }
}
