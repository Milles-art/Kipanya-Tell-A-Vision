<?php

namespace App\Http\Controllers\Site;

use App\Models\Content\Video;
use App\Models\Content\VideoTheme;
use Illuminate\View\View;

class HomeController
{
    public function __invoke(): View
    {
        $videos = Video::query()->active()->with('theme');

        $featured = (clone $videos)->where('is_featured', true)->latest('published_at')->first()
            ?? (clone $videos)->latest('published_at')->first();

        $latest = (clone $videos)->latest('published_at')->take(8)->get();

        $top = (clone $videos)->orderByDesc('view_count')->take(5)->get();

        $shelves = VideoTheme::query()
            ->active()
            ->orderBy('sort_order')
            ->withCount(['videos as videos_count' => fn ($query) => $query->active()])
            ->with(['videos' => fn ($query) => $query->active()->take(4)])
            ->get()
            ->filter(fn (VideoTheme $theme) => $theme->videos->isNotEmpty());

        $counts = [
            'videos' => Video::query()->active()->count(),
            'themes' => VideoTheme::query()->active()->count(),
        ];

        return view('public.home', compact('featured', 'latest', 'top', 'shelves', 'counts'));
    }
}
