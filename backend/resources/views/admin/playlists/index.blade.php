@extends('admin.layout', ['title' => 'Playlists', 'heading' => 'Playlists'])

@section('content')
    <div class="panel">
        <div class="panel-head">
            <div>
                <h2>YouTube playlists</h2>
                <p>Each playlist feeds one theme. Change the mapping here instead of editing code.</p>
            </div>
        </div>
        <div class="panel-body flush">
            <table>
                <thead>
                <tr><th>Playlist</th><th>Videos</th><th>Theme &amp; settings</th><th>Sync</th></tr>
                </thead>
                <tbody>
                @foreach($playlists as $playlist)
                    <tr>
                        <td>
                            <form id="playlist-{{ $playlist->id }}" method="POST" action="{{ route('admin.playlists.update', $playlist) }}">
                                @csrf
                                @method('PUT')
                                <input type="text" name="title" value="{{ $playlist->title }}" maxlength="180" aria-label="Playlist title">
                                <div class="meta">{{ $playlist->youtube_id }}</div>
                        </td>
                        <td>{{ $playlist->videos_count }}</td>
                        <td>
                                <div class="inline-form">
                                    <select name="theme_id" aria-label="Theme">
                                        <option value="">No theme</option>
                                        @foreach($themes as $theme)
                                            <option value="{{ $theme->id }}" @selected($playlist->theme_id === $theme->id)>{{ $theme->name }}</option>
                                        @endforeach
                                    </select>
                                    <input type="number" name="sort_order" value="{{ $playlist->sort_order }}" min="0" max="9999" style="width:76px" aria-label="Order">
                                    <label class="check"><input type="checkbox" name="is_active" value="1" @checked($playlist->is_active)> Active</label>
                                    <label class="check"><input type="checkbox" name="retag_videos" value="1"> Retag existing</label>
                                    <button type="submit" class="btn ghost small">Save</button>
                                </div>
                            </form>
                        </td>
                        <td>
                            <form method="POST" action="{{ route('admin.playlists.sync', $playlist) }}">
                                @csrf
                                <button type="submit" class="btn ghost small">Sync</button>
                            </form>
                            <div class="meta">{{ $playlist->last_synced_at?->diffForHumans() ?? 'never' }}</div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
