<?php

namespace App\Http\Resources;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AddressResource extends JsonResource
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
            'customer' => $this->whenLoaded('customer', fn() => [
                'id' => $this->customer->id,
                'name' => $this->customer->name,
            ]),
            'country' => $this->country,
            'city' => $this->city,
            'street' => $this->street,
            'house_number' => $this->house_number,
            'latitude' => $this->whenNotNull($this->latitude, fn() => (float) $this->latitude),
            'longitude' => $this->whenNotNull($this->longitude, fn() => (float) $this->longitude),
            'is_default' => (bool) $this->is_default,
            'created_at' => optional($this->created_at)?->format("Y-m-d H:i:s"),
        ];
    }
}
