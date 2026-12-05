<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Content\Video;
use App\Models\Content\VideoPlaylist;
use App\Models\Content\VideoSyncLog;
use App\Models\Content\VideoTheme;
use App\Services\Content\VideoIngestionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class ContentController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'theme' => ['nullable', 'integer'],
        ]);

        $videos = Video::query()
            ->with(['theme', 'playlist'])
            ->when($filters['q'] ?? null, fn ($query, string $q) => $query->where('title', 'like', "%{$q}%"))
            ->when($filters['theme'] ?? null, fn ($query, int $themeId) => $query->where('theme_id', $themeId))
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.content.index', [
            'videos' => $videos,
            'themes' => VideoTheme::query()->orderBy('sort_order')->get(),
            'playlists' => VideoPlaylist::query()->with('theme')->orderBy('sort_order')->get(),
            'lastSync' => VideoSyncLog::query()->latest('id')->first(),
            'recentLogs' => VideoSyncLog::query()->latest('id')->limit(5)->get(),
            'filters' => $filters,
            'totalVideos' => Video::query()->count(),
        ]);
    }

    public function sync(VideoIngestionService $ingestion): RedirectResponse
    {
        $result = $ingestion->ingestAllActive();

        if ($result['failed'] > 0) {
            return back()->withErrors(['sync' => "Sync finished with {$result['failed']} failed playlist(s). {$result['created']} new, {$result['updated']} updated."]);
        }

        return back()->with('success', "Sync finished: {$result['created']} new, {$result['updated']} updated.");
    }

    public function updateVideo(Request $request, Video $video): RedirectResponse
    {
        $validated = $request->validate([
            'theme_id' => ['nullable', 'integer', 'exists:video_themes,id'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $video->update([
            'theme_id' => $validated['theme_id'] ?? null,
            'is_active' => (bool) ($validated['is_active'] ?? false),
        ]);

        return back()->with('success', 'Video updated.');
    }

    public function destroyVideo(Video $video): RedirectResponse
    {
        $video->delete();

        return back()->with('success', 'Video removed.');
    }

    public function updatePlaylists(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'mapping' => ['required', 'array'],
            'mapping.*' => ['nullable', 'integer', 'exists:video_themes,id'],
        ]);

        foreach ($validated['mapping'] as $playlistId => $themeId) {
            VideoPlaylist::query()
                ->whereKey((int) $playlistId)
                ->update(['theme_id' => $themeId ?: null]);
        }

        return back()->with('success', 'Theme mapping saved.');
    }
}
