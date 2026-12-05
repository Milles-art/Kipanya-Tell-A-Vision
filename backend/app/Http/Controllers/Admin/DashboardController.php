<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Content\Video;
use App\Models\Content\VideoPlaylist;
use App\Models\Content\VideoSyncLog;
use App\Models\Content\VideoTheme;
use Illuminate\View\View;

final class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'videoCount' => Video::query()->count(),
            'activeVideoCount' => Video::query()->where('is_active', true)->count(),
            'unassignedCount' => Video::query()->whereNull('theme_id')->count(),
            'themeCount' => VideoTheme::query()->where('is_active', true)->count(),
            'playlistCount' => VideoPlaylist::query()->where('is_active', true)->count(),
            'lastSync' => VideoSyncLog::query()->latest('id')->first(),
            'themes' => VideoTheme::query()
                ->withCount('videos')
                ->orderBy('sort_order')
                ->get(),
        ]);
    }
}
