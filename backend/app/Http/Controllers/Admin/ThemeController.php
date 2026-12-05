<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Content\VideoTheme;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class ThemeController extends Controller
{
    public function index(): View
    {
        return view('admin.themes.index', [
            'themes' => VideoTheme::query()
                ->withCount(['videos', 'playlists'])
                ->orderBy('sort_order')
                ->get(),
        ]);
    }

    public function update(Request $request, VideoTheme $theme): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $theme->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? $theme->sort_order),
            'is_active' => (bool) ($validated['is_active'] ?? false),
        ]);

        return back()->with('success', "Theme \"{$theme->name}\" saved.");
    }
}
