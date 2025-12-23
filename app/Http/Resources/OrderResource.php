<?php

namespace App\Http\Resources;

use App\Http\Resources\Global\ProfileResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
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
            'customer_id' => $this->customer_id,
            'customer' => new ProfileResource($this->whenLoaded('customer')),
            'address' => new AddressResource($this->whenLoaded('address')),
            'note' => $this->note,
            'status' => $this->status,
            'payment_method' => $this->payment_method ?? null,
            'shipping_cost' => (float) ($this->shipping_cost ?? 0),
            'tax' => (float) ($this->tax ?? 0),
            'designs_total' => (float) ($this->designs_total ?? 0),
            'grand_total' => (float) ($this->grand_total ?? 0),
            'items' => ItemResource::collection($this->whenLoaded('items')),
            'reviews'=> ReviewResource::collection($this->whenLoaded('reviews')),
            "created_at" => $this->created_at->format("Y-m-d H:i:s"),
            "updated_at" => $this->updated_at->format("Y-m-d H:i:s"),
        ];
    }
}
