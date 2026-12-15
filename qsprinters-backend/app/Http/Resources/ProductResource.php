<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** Shapes a Product exactly like the object products.js already expects. */
class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'name'        => $this->name,
            'category'    => $this->category,
            'image'       => $this->image,
            'description' => $this->description,
            'sizes'       => $this->sizes,
            'material'    => $this->material,
            'printing'    => $this->printing,
            'moq'         => $this->moq,
            'info'        => $this->info,
        ];
    }
}
