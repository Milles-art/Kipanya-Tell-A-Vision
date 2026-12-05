@extends('admin.layout', ['title' => 'Videos', 'heading' => 'Videos'])

@section('content')
    <div class="panel">
        <div class="panel-head">
            <form method="GET" action="{{ route('admin.videos.index') }}" class="filters" style="width:100%">
                <div class="grow">
                    <label class="field" for="q">Search</label>
                    <input id="q" type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Video title…">
                </div>
                <div>
                    <label class="field" for="theme">Theme</label>
                    <select id="theme" name="theme">
                        <option value="">All themes</option>
                        @foreach($themes as $theme)
                            <option value="{{ $theme->id }}" @selected((int)($filters['theme'] ?? 0) === $theme->id)>{{ $theme->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="field" for="playlist">Playlist</label>
                    <select id="playlist" name="playlist">
                        <option value="">All playlists</option>
                        @foreach($playlists as $playlist)
                            <option value="{{ $playlist->id }}" @selected((int)($filters['playlist'] ?? 0) === $playlist->id)>{{ $playlist->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div style="min-width:auto">
                    <button type="submit" class="btn primary">Filter</button>
                    <a href="{{ route('admin.videos.index') }}" class="btn ghost">Reset</a>
                </div>
            </form>
        </div>

        <div class="panel-body flush">
            @if($videos->isEmpty())
                <div class="empty">No videos match these filters. Run a sync to pull more from YouTube.</div>
            @else
                <table>
                    <thead>
                    <tr><th>Video</th><th>Published</th><th>Theme &amp; visibility</th><th></th></tr>
                    </thead>
                    <tbody>
                    @foreach($videos as $video)
                        <tr>
                            <td>
                                <div style="display:flex;gap:12px;align-items:center">
                                    <img src="{{ $video->thumbnail_url ?? 'https://i.ytimg.com/vi/'.$video->youtube_id.'/hqdefault.jpg' }}" alt="" class="thumb" loading="lazy">
                                    <div>
                                        <a class="title" href="{{ $video->watch_url }}" target="_blank" rel="noopener">{{ $video->title }}</a>
                                        <div class="meta">{{ $video->playlist?->title ?? 'No playlist' }} · {{ $video->youtube_id }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $video->published_at?->format('d M Y') ?? '—' }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.videos.update', $video) }}" class="inline-form">
                                    @csrf
                                    @method('PUT')
                                    <select name="theme_id" aria-label="Theme for {{ $video->title }}">
                                        <option value="">No theme</option>
                                        @foreach($themes as $theme)
                                            <option value="{{ $theme->id }}" @selected($video->theme_id === $theme->id)>{{ $theme->name }}</option>
                                        @endforeach
                                    </select>
                                    <label class="check"><input type="checkbox" name="is_active" value="1" @checked($video->is_active)> Visible</label>
                                    <button type="submit" class="btn ghost small">Save</button>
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
    </div>
@endsection
