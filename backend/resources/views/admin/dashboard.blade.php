@extends('admin.layout', ['title' => 'Dashboard', 'heading' => 'Dashboard'])

@section('content')
    <div class="cards">
        <div class="card">
            <p class="kicker">Videos</p>
            <p class="value">{{ $videoCount }}</p>
            <p class="sub">{{ $activeVideoCount }} visible on the site</p>
        </div>
        <div class="card">
            <p class="kicker">Themes</p>
            <p class="value">{{ $themeCount }}</p>
            <p class="sub">active themes</p>
        </div>
        <div class="card">
            <p class="kicker">Playlists</p>
            <p class="value">{{ $playlistCount }}</p>
            <p class="sub">syncing from YouTube</p>
        </div>
        <div class="card">
            <p class="kicker">Needs a theme</p>
            <p class="value">{{ $unassignedCount }}</p>
            <p class="sub">videos not in a theme yet</p>
        </div>
    </div>

    <div class="panel">
        <div class="panel-head">
            <div>
                <h2>Sync from YouTube</h2>
                <p>Pull the latest videos from every active playlist. Runs automatically every 6 hours too.</p>
            </div>
            <form method="POST" action="{{ route('admin.sync.store') }}">
                @csrf
                <button type="submit" class="btn primary">Sync now</button>
            </form>
        </div>
        <div class="panel-body">
            @if($lastSync)
                <p class="hint" style="margin:0">
                    Last sync {{ $lastSync->created_at->diffForHumans() }}:
                    <span class="tag {{ $lastSync->status === 'success' ? 'green' : 'red' }}">{{ $lastSync->status }}</span>
                    {{ $lastSync->created_count }} new · {{ $lastSync->updated_count }} updated
                    @if($lastSync->message) · {{ $lastSync->message }} @endif
                </p>
            @else
                <p class="hint" style="margin:0">No sync has run yet.</p>
            @endif
        </div>
    </div>

    <div class="panel">
        <div class="panel-head">
            <div>
                <h2>Themes at a glance</h2>
                <p>How many videos each theme has right now.</p>
            </div>
            <a class="btn ghost small" href="{{ route('admin.themes.index') }}">Manage themes</a>
        </div>
        <div class="panel-body flush">
            <table>
                <thead>
                <tr><th>Theme</th><th>Videos</th><th>Status</th></tr>
                </thead>
                <tbody>
                @foreach($themes as $theme)
                    <tr>
                        <td class="title">{{ $theme->name }}</td>
                        <td>{{ $theme->videos_count }}</td>
                        <td>
                            <span class="tag {{ $theme->is_active ? 'green' : 'red' }}">{{ $theme->is_active ? 'active' : 'hidden' }}</span>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
