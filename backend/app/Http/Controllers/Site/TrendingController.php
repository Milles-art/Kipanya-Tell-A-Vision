<?php

namespace App\Http\Controllers\Site;

use App\Models\Content\Video;
use App\Models\Content\VideoTheme;
use Illuminate\View\View;

class TrendingController
{
    public function __invoke(): View
    {
        $themeSlug = (string) request()->query('theme', '');

        $videos = Video::query()
            ->active()
            ->with('theme')
            ->when($themeSlug !== '', fn ($query) => $query->whereHas('theme', fn ($q) => $q->where('slug', $themeSlug)))
            ->orderByDesc('view_count')
            ->take(30)
            ->get();

        $themes = VideoTheme::query()->active()->orderBy('sort_order')->get();

        $topTheme = $videos->groupBy(fn (Video $video) => $video->theme?->name ?? 'Others')
            ->sortByDesc(fn ($group) => $group->sum('view_count'))
            ->keys()
            ->first();

        $stats = [
            'views' => $videos->sum('view_count'),
            'ranked' => $videos->count(),
            'topTheme' => $topTheme ?: '—',
        ];

        return view('public.trending', compact('videos', 'themes', 'stats', 'themeSlug'));
    }
}
