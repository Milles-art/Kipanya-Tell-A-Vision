<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Content\VideoPlaylist;
use App\Models\Content\VideoTheme;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class PlaylistController extends Controller
{
    public function index(): View
    {
        return view('admin.playlists.index', [
            'playlists' => VideoPlaylist::query()
                ->with('theme')
                ->withCount('videos')
                ->orderBy('sort_order')
                ->get(),
            'themes' => VideoTheme::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request, VideoPlaylist $playlist): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'theme_id' => ['nullable', 'integer', 'exists:video_themes,id'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ]);

        $playlist->update([
            'title' => $validated['title'],
            'theme_id' => $validated['theme_id'] ?? null,
            'is_active' => (bool) ($validated['is_active'] ?? false),
            'sort_order' => (int) ($validated['sort_order'] ?? $playlist->sort_order),
        ]);

        if ($request->boolean('retag_videos')) {
            // Explicit opt-in: apply the new theme to videos that already
            // belong to this playlist, without touching other playlists.
            $playlist->videos()->update(['theme_id' => $playlist->theme_id]);
        }

        return back()->with('success', "Playlist \"{$playlist->title}\" saved.");
    }
}
