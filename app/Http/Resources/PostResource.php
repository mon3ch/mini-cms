<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'excerpt' => $this->excerpt,
            'published_at' => $this->published_at?->utc()->toIso8601String(),
            'author' => $this->whenLoaded('user', fn () => $this->user->name),
            'category' => new CategoryResource($this->whenLoaded('category')),
            'tags' => $this->whenLoaded('tags', fn () => $this->tags->pluck('name')->values()),
            'body' => $this->when($request->routeIs('api.posts.show'), $this->body),
            'url' => route('posts.show', $this->resource),
        ];
    }
}
