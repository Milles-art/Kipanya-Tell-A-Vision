<?php

namespace App\Http\Resources;

use App\Models\Content\VideoTheme;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin VideoTheme */
class ThemeResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'name' => $this->name,
            'description' => $this->description,
            'color' => $this->color,
            'is_active' => $this->is_active,
            'sort_order' => $this->sort_order,
            'videos_count' => $this->whenCounted('videos'),
            'videos' => VideoResource::collection($this->whenLoaded('videos')),
        ];
    }
}
