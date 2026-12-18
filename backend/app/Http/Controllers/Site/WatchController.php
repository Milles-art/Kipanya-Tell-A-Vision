<?php

namespace App\Http\Controllers\Site;

use App\Models\Content\Video;
use Illuminate\View\View;

class WatchController
{
    public function __invoke(string $youtubeId): View
    {
        $video = Video::query()
            ->active()
            ->with('theme')
            ->where('youtube_id', $youtubeId)
            ->firstOrFail();

        // Count one view per video per session instead of every reload.
        $viewedKey = 'viewed-video-'.$video->getKey();
        if (! session()->has($viewedKey)) {
            $video->increment('view_count');
            session()->put($viewedKey, true);
        }

        $related = Video::query()
            ->active()
            ->whereKeyNot($video->getKey())
            ->when($video->theme_id, fn ($query) => $query->where('theme_id', $video->theme_id))
            ->orderByDesc('published_at')
            ->take(8)
            ->get();

        if ($related->count() < 8) {
            $fill = Video::query()
                ->active()
                ->whereKeyNot($video->getKey())
                ->whereNotIn('id', $related->pluck('id'))
                ->orderByDesc('published_at')
                ->take(8 - $related->count())
                ->get();
            $related = $related->concat($fill);
        }

        return view('public.watch.show', compact('video', 'related'));
    }
}
