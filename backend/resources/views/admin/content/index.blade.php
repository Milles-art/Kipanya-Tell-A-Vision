@extends('admin.layout', ['title' => 'Videos'])

@section('content')
    {{-- 1. Sync --}}
    <section class="hero">
        <div>
            <h1>Your videos</h1>
            <p class="hero-sub">
                {{ $totalVideos }} videos ·
                @if($lastSync)
                    last sync {{ $lastSync->created_at->diffForHumans() }}
                    <span class="tag {{ $lastSync->status === 'success' ? 'green' : 'red' }}">{{ $lastSync->status }}</span>
                @else
                    never synced
                @endif
            </p>
        </div>
        <form method="POST" action="{{ route('admin.sync') }}">
            @csrf
            <button type="submit" class="btn primary big">Sync from YouTube</button>
        </form>
    </section>

    {{-- 2. Theme mapping --}}
    <section class="panel">
        <div class="panel-head">
            <div>
                <h2>Which playlist belongs to which theme?</h2>
                <p>A new video gets the theme of its playlist. Change it here any time.</p>
            </div>
        </div>
        <form method="POST" action="{{ route('admin.playlists.update') }}">
            @csrf
            @method('PUT')
            <div class="panel-body">
                <div class="mapping">
                    @foreach($playlists as $playlist)
                        <label class="mapping-row">
                            <span class="mapping-name">{{ $playlist->title }}</span>
                            <select name="mapping[{{ $playlist->id }}]" aria-label="Theme for {{ $playlist->title }}">
                                <option value="">No theme</option>
                                @foreach($themes as $theme)
                                    <option value="{{ $theme->id }}" @selected($playlist->theme_id === $theme->id)>{{ $theme->name }}</option>
                                @endforeach
                            </select>
                        </label>
                    @endforeach
                </div>
            </div>
            <div class="panel-foot">
                <button type="submit" class="btn primary">Save mapping</button>
            </div>
        </form>
    </section>

    {{-- 3. Videos --}}
    <section class="panel">
        <div class="panel-head">
            <div>
                <h2>All videos</h2>
                <p>Pick a theme or hide a video. Changes save instantly.</p>
            </div>
            <form method="GET" action="{{ route('admin.dashboard') }}" class="search-form">
                <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Search title…" aria-label="Search videos">
                <select name="theme" aria-label="Filter by theme">
                    <option value="">All themes</option>
                    @foreach($themes as $theme)
                        <option value="{{ $theme->id }}" @selected((int)($filters['theme'] ?? 0) === $theme->id)>{{ $theme->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn ghost">Filter</button>
            </form>
        </div>

        <div class="panel-body flush">
            @if($videos->isEmpty())
                <div class="empty">No videos match. Try a sync or a different search.</div>
            @else
                <table>
                    <thead>
                    <tr><th>Video</th><th>Theme</th><th>Shown</th><th></th></tr>
                    </thead>
                    <tbody>
                    @foreach($videos as $video)
                        <tr class="{{ $video->is_active ? '' : 'is-hidden' }}">
                            <td>
                                <div class="video-cell">
                                    <img src="{{ $video->thumbnail_url ?? 'https://i.ytimg.com/vi/'.$video->youtube_id.'/hqdefault.jpg' }}" alt="" class="thumb" loading="lazy">
                                    <div class="video-meta">
                                        <a class="title" href="{{ $video->watch_url }}" target="_blank" rel="noopener">{{ $video->title }}</a>
                                        <span class="meta">{{ $video->published_at?->format('d M Y') ?? 'No date' }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <form method="POST" action="{{ route('admin.videos.update', $video) }}">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="is_active" value="{{ $video->is_active ? 1 : 0 }}">
                                    <select name="theme_id" onchange="this.form.submit()" aria-label="Theme for {{ $video->title }}">
                                        <option value="">No theme</option>
                                        @foreach($themes as $theme)
                                            <option value="{{ $theme->id }}" @selected($video->theme_id === $theme->id)>{{ $theme->name }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                            <td>
                                <form method="POST" action="{{ route('admin.videos.update', $video) }}">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="theme_id" value="{{ $video->theme_id }}">
                                    <input type="hidden" name="is_active" value="{{ $video->is_active ? 0 : 1 }}">
                                    <button type="submit" class="switch {{ $video->is_active ? 'on' : '' }}" aria-pressed="{{ $video->is_active ? 'true' : 'false' }}" aria-label="{{ $video->is_active ? 'Hide' : 'Show' }} {{ $video->title }}">
                                        <span></span>
                                    </button>
                                </form>
                            </td>
                            <td>
                                <form method="POST" action="{{ route('admin.videos.destroy', $video) }}" onsubmit="return confirm('Remove this video from the catalogue?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn danger small">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
                {{ $videos->links('admin.partials.pagination') }}
            @endif
        </div>
    </section>

    {{-- 4. Recent sync messages --}}
    @if($recentLogs->isNotEmpty())
        <section class="panel">
            <div class="panel-head">
                <div>
                    <h2>Recent syncs</h2>
                    <p>Newest first. Failures are shown in red.</p>
                </div>
            </div>
            <div class="panel-body">
                <ul class="log-list">
                    @foreach($recentLogs as $log)
                        <li>
                            <span class="meta">{{ $log->created_at->format('d M H:i') }}</span>
                            <span class="tag {{ $log->status === 'success' ? 'green' : 'red' }}">{{ $log->status }}</span>
                            <span>{{ $log->playlist_youtube_id ?? 'all playlists' }}</span>
                            <span class="meta">{{ $log->created_count }} new · {{ $log->updated_count }} updated</span>
                            @if($log->message)<span class="meta">{{ \Illuminate\Support\Str::limit($log->message, 80) }}</span>@endif
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif
@endsection
