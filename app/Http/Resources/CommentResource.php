<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CommentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $currentUser = $request->user();
        return [
            'id' => $this->id,
            'body' => $this->body,
            'author' => [
                'id' => $this->user->id,
                'name' => $this->user->name,
                'username' => $this->user->username,
            ],
            // Признак друга для автора комментария
            'is_friend' => $currentUser && $this->user
                ? $currentUser->isFriendWith($this->user)
                : false,
            // Данные основной сущности в выводе вспомогательной сущности
            'turtle' => new TurtleResource($this->whenLoaded('turtle', fn () => $this->turtle, $this->turtle)),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
