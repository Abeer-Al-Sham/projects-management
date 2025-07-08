<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
             return [
            'id'         => $this->id,
            'name'       => $this->name,
            'description'=> $this->description,
            'status'     => $this->status,
            'priority'   => $this->priority,
            'due_date'   => $this->due_date ? $this->due_date->toDateString() : null,
            'assigned_to'=> $this->assignedTo?->only(['id', 'name']),
            'project'    => $this->project?->only(['id', 'name']),
            'comments_count' => $this->whenCounted('comments'),
            'was_recently_created' => $this->wasRecentlyCreated,
            'created_at' => $this->created_at?->toDateTimeString(),
        ];
    }
}
    
