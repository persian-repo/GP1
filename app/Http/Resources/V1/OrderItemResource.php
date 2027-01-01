<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $item = $this->resource;

        $image = null;
        if ($item->product) {
            if (!empty($item->product->thumbnail)) {
                $image = $item->product->thumbnail;
            } elseif ($item->product->relationLoaded('images') && $item->product->images->isNotEmpty()) {
                $first = $item->product->images->firstWhere('image') ?? $item->product->images->first();
                $image = $first?->image;
            }
        }

        $unitPrice = (int) ($item->unit_price ?? 0);
        $qty       = (int) ($item->quantity   ?? 0);
        $total     = (int) ($item->total_price ?? ($unitPrice * $qty));

        return [
            'product_id' => $item->product_id,
            'title'      => $item->product?->title ?? $item->product_title ?? 'محصول حذف شده',
            'image'      => $image,
            'image_url'  => $image ? asset('storage/' . ltrim($image, '/')) : null,
            'price'      => $unitPrice,
            'quantity'   => $qty,
            'total'      => $total,
            'slug'       => $item->product?->slug,
        ];
    }
}