<?php

namespace App\Http\Controllers\Api;
use App\Models\Notification;
use App\Http\Controllers\Controller;
use App\Http\Requests\Notification\StoreNotificationRequest;
use App\Http\Resources\NotificationResource;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{

     protected $service;

    public function __construct(NotificationService $service)
    {
        $this->service = $service;
    }

      /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $notifications = $this->service->getUserNotifications(Auth::user()->id);

        return NotificationResource::collection($notifications);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreNotificationRequest $request)
    {
         $notification = $this->service->create($request->validated());

        return $this->success([$this->success(['status' => true,
          'data' =>new NotificationResource($notification)]),201]);
    }

    /**
     * Display the specified resource.
     */

  public function show(string $id)
{
    
    $notification = $this->service->findById($id);
    $this->authorize('view', $notification);
    return $this->success([
        'status' => true,
        'data' =>  NotificationResource::collection($notification),
    ]);
    }

    public function markAsRead(Notification $notification)
    {
        $this->authorize('markAsRead', $notification);

        $notification = $this->service->markAsRead($notification);

        return  $this->success([$this->success([new NotificationResource($notification)])]);
    }

}
