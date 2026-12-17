<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Content\Video;
use App\Models\Content\VideoSyncLog;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'total' => Video::query()->count(),
                'featured' => Video::query()->where('is_featured', true)->count(),
                'hidden' => Video::query()->where('is_active', false)->count(),
            ],
            'recent' => Video::query()
                ->with('theme')
                ->orderByDesc('published_at')
                ->limit(6)
                ->get(),
            'lastSync' => VideoSyncLog::query()->latest('id')->first(),
        ]);
    }
}
