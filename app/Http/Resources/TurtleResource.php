<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TurtleResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $currentUser = $request->user();

        return [
            'id' => $this->id,
            'title' => $this->title,
            'type' => $this->type,
            'description' => $this->description,
            'details' => $this->details,
            'publication_date' => $this->publication_date?->format('Y-m-d'),
            'image_url' => $this->image_url,
            'owner' => [
                'id' => $this->user->id,
                'name' => $this->user->name,
                'username' => $this->user->username,
            ],
            // признак друга: true, если владелец записи есть в друзьях у текущего API-пользователя
            'is_friend' => $currentUser && $this->user
                ? $currentUser->isFriendWith($this->user)
                : false,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
