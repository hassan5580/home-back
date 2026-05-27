<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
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
            'des' => $this->des,
            'price' => $this->price,
            'status' => $this->status,
            'image' => request()->routeIs('product.show')
                ? $this->getMedia('images-product')->map(
                    fn ($image) => $image->getUrl()
                )
                : $this->getFirstMediaUrl('images-product'),
        ];
    }
}
