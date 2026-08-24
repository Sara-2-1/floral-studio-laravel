<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->itemname,
            'price' => $this->price,
            'quantity' => $this->qty,
            'color' => $this->color,
            'image' => $this->image,
            'category_id' => $this->itemgroupno,
            'created_at' => $this->created_at,
        ];
    }
}
