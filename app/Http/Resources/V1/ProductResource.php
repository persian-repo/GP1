<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $data = parent::toArray($request);

        $data['thumbnail_url'] = $this->thumbnail
            ? asset('storage/' . ltrim($this->thumbnail, '/'))
            : null;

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