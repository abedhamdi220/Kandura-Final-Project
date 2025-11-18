<?php

namespace App\Http\Resources\Global;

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
            'user' => $this->whenLoaded('user', fn() => [
                'id' => $this->user->id,
                'name' => $this->user->name,
            ]),
            'country' => $this->country,
            'city' => $this->city,
            'street' => $this->street,
            'house_number' => $this->house_number,
            'latitude' => $this->whenNotNull($this->latitude, fn() => (float) $this->latitude),
            'longitude' => $this->whenNotNull($this->longitude, fn() => (float) $this->longitude),
            'is_default' => (bool) $this->is_default,
            'created_at' => optional($this->created_at)?->toIso8601String(),
        ];
    }
}
