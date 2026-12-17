@extends('admin.layout')

@section('title', 'Sync log')
@section('eyebrow', 'YouTube')
@section('heading', 'Sync log')
@section('sub', 'Every import from the channel feed, newest first.')

@section('actions')
    <form method="POST" action="{{ route('admin.sync.store') }}">
        @csrf
        <button type="submit" class="btn primary">Sync now</button>
    </form>
@endsection

@section('content')
    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th>When</th>
                    <th>Status</th>
                    <th>Playlist</th>
                    <th>New</th>
                    <th>Updated</th>
                    <th>Message</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($logs as $log)
                    <tr>
                        <td class="mono" style="font-size:12px; white-space:nowrap;">{{ $log->created_at?->format('M j, H:i') }}</td>
                        <td><span class="badge {{ $log->status === 'success' ? 'live' : 'hidden' }}">{{ $log->status }}</span></td>
                        <td class="mono" style="font-size:12px;">{{ $log->playlist_youtube_id ?: 'all' }}</td>
                        <td>{{ $log->created_count }}</td>
                        <td>{{ $log->updated_count }}</td>
                        <td class="muted" style="font-size:13px;">{{ $log->message }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="empty">No syncs yet.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="pager">
            <span>{{ $logs->total() }} runs</span>
            <span style="display:flex; gap:8px;">
                @if ($logs->previousPageUrl())
                    <a class="btn small" href="{{ $logs->previousPageUrl() }}">← Previous</a>
                @endif
                @if ($logs->nextPageUrl())
                    <a class="btn small" href="{{ $logs->nextPageUrl() }}">Next →</a>
                @endif
            </span>
        </div>
    </div>
@endsection
