<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\VideoResource;
use App\Models\Content\Video;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class VideoController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $status = (string) $request->query('status', 'all');

        $videos = Video::query()
            ->with('theme')
            ->when($request->filled('q'), fn ($query) => $query->where('title', 'like', '%'.$request->string('q').'%'))
            ->when($request->filled('theme'), fn ($query) => $query->whereHas('theme', fn ($q) => $q->where('slug', $request->string('theme'))))
            ->when($status === 'visible', fn ($query) => $query->where('is_active', true))
            ->when($status === 'featured', fn ($query) => $query->where('is_featured', true))
            ->when(
                $request->boolean('include_hidden'),
                fn ($query) => $query,
                fn ($query) => $query->where('is_active', $status === 'hidden' ? false : true),
            )
            ->orderByDesc('published_at')
            ->paginate(min(100, max(1, (int) $request->query('per_page', 20))))
            ->withQueryString();

        return VideoResource::collection($videos);
    }

    public function show(Video $video): VideoResource
    {
        return new VideoResource($video->load('theme'));
    }

    public function incrementViews(Video $video): VideoResource
    {
        $video->increment('view_count');

        return new VideoResource($video->load('theme'));
    }
}
