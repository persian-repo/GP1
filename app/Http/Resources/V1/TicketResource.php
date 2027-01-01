<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TicketResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $data = parent::toArray($request);

        $data['latest_message'] = $this->whenLoaded('latestMessage', function () {
            return new TicketMessageResource($this->latestMessage);
        });

        $data['messages'] = $this->whenLoaded('messages', function () {
            return TicketMessageResource::collection($this->messages)->resolve();
        });

        return $data;
    }
}