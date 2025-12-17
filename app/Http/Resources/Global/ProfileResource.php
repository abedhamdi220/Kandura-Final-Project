<?php

namespace App\Http\Resources\Global;

use App\Http\Resources\Global\MediaResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;


class ProfileResource extends JsonResource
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
            'name' => $this->profile ? $this->profile->name : null,
            'phone' => $this->phone,
             'media' => $this->media ? new MediaResource($this->whenLoaded('media')) : null,
            'is_active' => $this->is_active,
            'email_verified_at' => $this->email_verified_at?->toIso8601String(),
            "created_at" => $this->created_at->format("Y-m-d H:i:s"),
            "updated_at" => $this->updated_at->format("Y-m-d H:i:s"),
        ];
    }
}
