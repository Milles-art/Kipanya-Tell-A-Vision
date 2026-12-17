<?php

namespace App\Http\Resources;

use App\Models\Content\Video;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Video */
class VideoResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'youtube_id' => $this->youtube_id,
            'title' => $this->title,
            'description' => $this->description,
            'published_at' => $this->published_at?->toISOString(),
            'thumbnail_url' => $this->thumbnail_url,
            'watch_url' => $this->watch_url,
            'view_count' => $this->view_count,
            'is_visible' => $this->is_active,
            'is_featured' => $this->is_featured,
            'is_short' => $this->is_short,
            'sort_order' => $this->sort_order,
            'theme' => $this->whenLoaded('theme', fn () => $this->theme ? [
                'id' => $this->theme->id,
                'slug' => $this->theme->slug,
                'name' => $this->theme->name,
                'color' => $this->theme->color,
            ] : null),
        ];
    }
}
