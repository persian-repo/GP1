<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TicketMessageResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $data = parent::toArray($request);

        $data['attachments'] = $this->whenLoaded('attachments', function () {
            return TicketAttachmentResource::collection($this->attachments)->resolve();
        });

        return $data;
    }
}