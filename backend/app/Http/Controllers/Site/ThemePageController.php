<?php

namespace App\Http\Controllers\Site;

use App\Models\Content\VideoTheme;
use Illuminate\View\View;

class ThemePageController
{
    public function index(): View
    {
        $themes = VideoTheme::query()
            ->active()
            ->withCount(['videos' => fn ($query) => $query->active()])
            ->with(['videos' => fn ($query) => $query->active()->take(4)])
            ->orderBy('sort_order')
            ->get();

        return view('public.themes.index', compact('themes'));
    }

    public function show(VideoTheme $theme): View
    {
        abort_unless($theme->is_active, 404);

        $theme->load([
            'videos' => fn ($query) => $query->active()->orderByDesc('published_at'),
        ]);

        return view('public.themes.show', compact('theme'));
    }
}
