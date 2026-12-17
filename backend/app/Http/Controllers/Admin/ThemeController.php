<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Content\Video;
use App\Models\Content\VideoTheme;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ThemeController extends Controller
{
    public function index(): View
    {
        return view('admin.themes.index', [
            'themes' => VideoTheme::query()
                ->with('videos')
                ->withCount('videos')
                ->orderBy('sort_order')
                ->get(),
        ]);
    }

    public function show(VideoTheme $theme): View
    {
        return view('admin.themes.show', [
            'theme' => $theme->loadCount('videos')->load('videos'),
            'allVideos' => Video::query()->orderByDesc('published_at')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:2000'],
            'color' => ['nullable', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'],
        ]);

        $base = Str::slug($data['name']) ?: 'theme';
        $slug = $base;
        $suffix = 2;

        while (VideoTheme::query()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        VideoTheme::query()->create([
            'name' => $data['name'],
            'slug' => $slug,
            'description' => $data['description'],
            'color' => $data['color'] ?? '#f2b632',
            'sort_order' => (int) VideoTheme::query()->max('sort_order') + 1,
        ]);

        return back()->with('status', "Created theme “{$data['name']}”.");
    }

    public function update(Request $request, VideoTheme $theme): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:120'],
            'description' => ['sometimes', 'nullable', 'string', 'max:2000'],
            'color' => ['sometimes', 'nullable', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'],
        ]);

        $values = [];

        foreach (['name', 'description', 'color'] as $field) {
            if (array_key_exists($field, $data)) {
                $values[$field] = $data[$field];
            }
        }

        $theme->update($values);

        return back()->with('status', "Saved theme “{$theme->name}”.");
    }

    public function videos(Request $request, VideoTheme $theme): RedirectResponse
    {
        $data = $request->validate([
            'video_ids' => ['sometimes', 'array'],
            'video_ids.*' => ['exists:videos,id'],
        ]);

        $ids = $data['video_ids'] ?? [];

        Video::query()
            ->where('theme_id', $theme->id)
            ->when($ids !== [], fn ($query) => $query->whereNotIn('id', $ids))
            ->update(['theme_id' => null]);

        if ($ids !== []) {
            Video::query()->whereIn('id', $ids)->update(['theme_id' => $theme->id]);
        }

        return back()->with('status', "Updated videos in “{$theme->name}”.");
    }
}
