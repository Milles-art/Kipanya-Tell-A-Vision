<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ThemeResource;
use App\Models\Content\VideoTheme;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Resources\Json\JsonResource;

class ThemeController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $themes = VideoTheme::query()
            ->where('is_active', true)
            ->with('videos')
            ->withCount('videos')
            ->orderBy('sort_order')
            ->get();

        return ThemeResource::collection($themes);
    }

    public function show(VideoTheme $theme): JsonResource
    {
        return new ThemeResource($theme->loadCount('videos')->load('videos'));
    }
}
