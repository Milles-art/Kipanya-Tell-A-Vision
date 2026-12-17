<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Content\VideoSyncLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Artisan;
use Illuminate\View\View;

class SyncController extends Controller
{
    public function store(): RedirectResponse
    {
        $exitCode = Artisan::call('kipanya:ingest-youtube-videos');
        $output = trim(Artisan::output());

        $status = $exitCode === 0 ? 'success' : 'error';

        return back()->with('status', $output !== '' ? $output : 'Sync finished.')
            ->with('sync_status', $status);
    }

    public function logs(): View
    {
        return view('admin.sync.logs', [
            'logs' => VideoSyncLog::query()->latest('id')->paginate(25),
        ]);
    }
}
