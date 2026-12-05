<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Content\VideoPlaylist;
use App\Models\Content\VideoSyncLog;
use App\Services\Content\VideoIngestionService;
use Illuminate\Http\RedirectResponse;

final class SyncController extends Controller
{
    public function store(VideoIngestionService $ingestion): RedirectResponse
    {
        $result = $ingestion->ingestAllActive();

        $message = "Sync finished: {$result['created']} new, {$result['updated']} updated";

        if ($result['failed'] > 0) {
            return back()->withErrors(['sync' => $message.", {$result['failed']} playlist(s) failed. Check the sync log."]);
        }

        return back()->with('success', $message.'.');
    }

    public function playlist(VideoPlaylist $playlist, VideoIngestionService $ingestion): RedirectResponse
    {
        try {
            $result = $ingestion->ingestPlaylist($playlist);
        } catch (\Throwable $e) {
            return back()->withErrors(['sync' => "Sync failed for {$playlist->title}: {$e->getMessage()}"]);
        }

        return back()->with('success', "Synced {$playlist->title}: {$result['created']} new, {$result['updated']} updated.");
    }

    public function log(): \Illuminate\View\View
    {
        return view('admin.sync-log.index', [
            'logs' => VideoSyncLog::query()->latest('id')->paginate(40),
        ]);
    }
}
