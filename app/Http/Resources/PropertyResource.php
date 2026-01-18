<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PropertyResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'price' => [
                'cents' => $this->price_cents,
                'formatted' => $this->formatted_price,
            ],
            'address' => [
                'street' => $this->street,
                'house_number' => $this->house_number,
                'house_number_addition' => $this->house_number_addition,
                'postal_code' => $this->postal_code,
                'city' => $this->city,
                'full' => $this->full_address,
            ],
            'status' => $this->status,
            'description' => $this->description,
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
