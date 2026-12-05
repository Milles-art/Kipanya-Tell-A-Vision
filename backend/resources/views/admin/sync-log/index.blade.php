@extends('admin.layout', ['title' => 'Sync log', 'heading' => 'Sync log'])

@section('content')
    <div class="panel">
        <div class="panel-head">
            <div>
                <h2>Recent syncs</h2>
                <p>Every automatic and manual run is recorded here, including failures.</p>
            </div>
        </div>
        <div class="panel-body flush">
            @if($logs->isEmpty())
                <div class="empty">Nothing has been synced yet.</div>
            @else
                <table>
                    <thead>
                    <tr><th>When</th><th>Playlist</th><th>Status</th><th>New</th><th>Updated</th><th>Message</th></tr>
                    </thead>
                    <tbody>
                    @foreach($logs as $log)
                        <tr>
                            <td>{{ $log->created_at->format('d M Y H:i') }}</td>
                            <td class="meta">{{ $log->playlist_youtube_id ?? 'all' }}</td>
                            <td><span class="tag {{ $log->status === 'success' ? 'green' : 'red' }}">{{ $log->status }}</span></td>
                            <td>{{ $log->created_count }}</td>
                            <td>{{ $log->updated_count }}</td>
                            <td class="meta">{{ \Illuminate\Support\Str::limit($log->message, 90) }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
                {{ $logs->links('admin.partials.pagination') }}
            @endif
        </div>
    </div>
@endsection
