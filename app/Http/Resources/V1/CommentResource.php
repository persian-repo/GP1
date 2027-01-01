<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CommentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'user_id'    => $this->user_id,
            'name'       => $this->name,
            'message'    => $this->message,
            'rating'     => $this->rating,
            'approved'   => (bool) $this->approved,
            'parent_id'  => $this->parent_id,
            'created_at' => $this->created_at?->format('Y/m/d H:i'),
            'replies'    => $this->whenLoaded('approvedReplies', function () {
                return CommentResource::collection($this->approvedReplies)->resolve();
            }),
        ];
    }
}