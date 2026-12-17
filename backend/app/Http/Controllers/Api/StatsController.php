<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Content\Video;
use App\Models\Content\VideoSyncLog;
use App\Models\Content\VideoTheme;
use Illuminate\Http\JsonResponse;

class StatsController extends Controller
{
    public function index(): JsonResponse
    {
        $lastSync = VideoSyncLog::query()->latest('id')->first();

        return response()->json([
            'videos_on_site' => Video::query()->where('is_active', true)->count(),
            'featured' => Video::query()->where('is_featured', true)->count(),
            'hidden' => Video::query()->where('is_active', false)->count(),
            'themes' => VideoTheme::query()->where('is_active', true)->count(),
            'total_views' => (int) Video::query()->sum('view_count'),
            'last_sync' => $lastSync ? [
                'status' => $lastSync->status,
                'checked_at' => $lastSync->created_at?->toISOString(),
                'created' => $lastSync->created_count,
                'updated' => $lastSync->updated_count,
            ] : null,
        ]);
    }
}
