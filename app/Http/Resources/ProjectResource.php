<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProjectResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
        'id' => $this->id,
        'team_id' => $this->team_id,
        'team_name' => $this-> whenLoaded('team',fn() => $this->team->name),
        'name' => $this->name,
        'description' => $this->description,
        'status' => $this->status,
        'due_date' => $this->due_date ? $this->due_date->toDateString() : null,
        'created_by' => $this->created_by_user_id,
       'members' => $this->whenLoaded('users', fn () => $this->users->pluck('name')),  // تأكد إنه في علاقة users في موديل Project
        'tasks_count' => $this->tasks_count ?? 0,
        'created_at' => $this->created_at?->toDateTimeString(),
        ];
    }
}
