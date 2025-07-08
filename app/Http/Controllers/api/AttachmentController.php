<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Attachment\AttachmentIndexRequest;
use App\Http\Requests\Attachment\StoreAttachmentRequest;
use App\Http\Resources\AttachmentResource;
use App\Models\Attachment;
use App\Services\AttachmentService;
use Illuminate\Foundation\Auth\Access\Authorizable;
use Illuminate\Http\Request;

class AttachmentController extends Controller
{
     use Authorizable;
    protected $service;

    public function __construct(AttachmentService $service)
    {
        $this->service = $service;
        $this->middleware('permission:create attachments')->only('store');
        $this->middleware('permission:delete attachments')->only('destroy');
    }

    /**
     * Display a listing of the resource.
     */

    public function index(AttachmentIndexRequest $request)
    {
        $this->authorize('viewAny', Attachment::class);
        $attachments = $this->service->getAttachmentsFor(
            $request->input('attachable_type'),
            $request->input('attachable_id'),
        );

        return $this->success([
            'data' => AttachmentResource::collection($attachments)
        ]);
    }
    /**
     * Display the specified resource.
     */
    public function show(Attachment $attachment)
    {
        $this->authorize('view', $attachment);

        return new AttachmentResource($attachment);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAttachmentRequest $request, AttachmentService $service)
    {    

         $this->authorize('create', Attachment::class);

        if (!$request->hasFile('attachment')) {
            return$this->success(['message' => 'File is required'], 422);
        }
        $data = $request->validated();
        $data['file'] = $request->file('attachment');

        $attachment = $service->create($data);

        return $this->success(['attachment' => new AttachmentResource($attachment)], 201);
    }

    /**
     * Download the attachment (with permission check if needed).
     */
    public function download(Attachment $attachment)
    {
        $this->authorize('download', $attachment);

        return $this->service->downloadAttachment($attachment);
    }
    /**
     * Remove the specified attachment from storage.
     */
    public function destroy(Attachment $attachment)
    {
        $this->authorize('delete', $attachment);
        $this->service->delete($attachment);

        return$this->success(['message' => 'Attachment deleted successfully.']);
    }
}
