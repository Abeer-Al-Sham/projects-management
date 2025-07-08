<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Log;

class CommentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {Log::info('Rendering CommentResource', ['id' => $this->id]);
        return [
          'id' => $this->id,
        'user_id' => $this->user_id,
        'user_name' => optional($this->user)->name,
        'content' => $this->content,
        'created_at' => $this->created_at->toDateTimeString(),

        ];
    }
}
