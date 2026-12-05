<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Content\Video;
use App\Models\Content\VideoPlaylist;
use App\Models\Content\VideoTheme;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class VideoController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'theme' => ['nullable', 'integer'],
            'playlist' => ['nullable', 'integer'],
        ]);

        $videos = Video::query()
            ->with(['theme', 'playlist'])
            ->when($filters['q'] ?? null, fn ($query, string $q) => $query->where('title', 'like', "%{$q}%"))
            ->when($filters['theme'] ?? null, fn ($query, int $themeId) => $query->where('theme_id', $themeId))
            ->when($filters['playlist'] ?? null, fn ($query, int $playlistId) => $query->where('playlist_id', $playlistId))
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(25)
            ->withQueryString();

        return view('admin.videos.index', [
            'videos' => $videos,
            'themes' => VideoTheme::query()->orderBy('sort_order')->get(),
            'playlists' => VideoPlaylist::query()->orderBy('sort_order')->get(),
            'filters' => $filters,
        ]);
    }

    public function update(Request $request, Video $video): RedirectResponse
    {
        $validated = $request->validate([
            'theme_id' => ['nullable', 'integer', 'exists:video_themes,id'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $video->update([
            'theme_id' => $validated['theme_id'] ?? null,
            'is_active' => (bool) ($validated['is_active'] ?? false),
        ]);

        return back()->with('success', "Video \"{$video->title}\" saved.");
    }

    public function destroy(Video $video): RedirectResponse
    {
        $title = $video->title;
        $video->delete();

        return back()->with('success', "Video \"{$title}\" removed.");
    }
}
