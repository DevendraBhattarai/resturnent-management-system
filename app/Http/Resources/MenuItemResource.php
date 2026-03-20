<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MenuItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
        'category_id'=>$this->category_id,
        'name'=>$this->name,
        'slug'=>$this->slug,
        'description'=>$this->description,
        'price'=>$this->price,
        'discount_price'=>$this->discount_price,
        'image'=>$this->image,
        'images'=>$this->images,
        'calories'=>$this->calories,
        'sort_order'=>$this->sort_order
    ];
    }
}
