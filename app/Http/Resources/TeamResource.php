<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TeamResource extends JsonResource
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
            'name' => $this->name,
            'owner_id' => $this->owner_id,
            'owner_name' => $this->owner?->name,
            'members_count' => $this->users->count(),
            'created_at' => $this->created_at?->toDateTimeString(),
            'users' => UserResource::collection($this->whenLoaded('users')),
        ];
    }
}
