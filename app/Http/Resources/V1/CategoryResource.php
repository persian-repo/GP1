<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $data = parent::toArray($request);

        if (!empty($this->icon)) {
            $data['icon_url'] = asset('storage/' . ltrim($this->icon, '/'));
        }

        $data['children'] = $this->whenLoaded('children', function () {
            return CategoryResource::collection($this->children)->resolve();
        });

        return $data;
    }
}