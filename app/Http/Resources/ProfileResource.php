<?php

namespace App\Http\Resources;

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
        return parent::toArray(
            'id' => $this->id,
            'name' => $this->user->name,
            'email' => $this->user->email,
            'bio' => $this->bio,
            'phone' => $this->phone,
            'avatar' => $this->avatar_url,
            'updated_at' => $this->updated_at?->toISOString(),
        );
    }
}
