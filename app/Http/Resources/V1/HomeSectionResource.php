<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class HomeSectionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $items = $this->items;
        $meta = null;

        if ($items instanceof LengthAwarePaginator) {
            $meta = [
                'current_page' => $items->currentPage(),
                'last_page'    => $items->lastPage(),
                'per_page'     => $items->perPage(),
                'total'        => $items->total(),
                'has_more'     => $items->hasMorePages(),
            ];
            $items = collect($items->items());
        }

        return [
            'id'    => $this->id,
            'title' => $this->title,
            'slug'  => $this->slug,
            'type'  => $this->type,
            'data'  => $this->data ?? null,
            'items' => $this->transformItems($items),
            'meta'  => $meta,
        ];
    }

    private function transformItems($items)
    {
        if (!$items instanceof Collection) {
            return $items;
        }

        return match ($this->type) {
            'product_slider' => ProductResource::collection($items)->resolve(),
            'post_slider', 'featured_posts', 'popular_posts', 'posts_list' =>
                PostResource::collection($items)->resolve(),
            'category_grid' => CategoryResource::collection($items)->resolve(),
            default => $items->values()->all(),
        };
    }
}