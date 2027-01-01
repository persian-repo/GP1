<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $data = parent::toArray($request);

        if (!empty($this->thumbnail)) {
            $data['thumbnail_url'] = asset('storage/' . ltrim($this->thumbnail, '/'));
        }

        if ($this->relationLoaded('images')) {
            $data['images'] = $this->images->map(function ($img) {
                return array_merge($img->toArray(), [
                    'url' => asset('storage/' . ltrim($img->image, '/')),
                ]);
            })->all();
        }

        return $data;
    }
}