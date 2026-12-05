@extends('admin.layout', ['title' => 'Themes', 'heading' => 'Themes'])

@section('content')
    <div class="panel">
        <div class="panel-head">
            <div>
                <h2>Video themes</h2>
                <p>Display name, order and visibility of each theme on the site.</p>
            </div>
        </div>
        <div class="panel-body flush">
            <table>
                <thead>
                <tr><th>Theme</th><th>Videos</th><th>Playlists</th><th>Settings</th></tr>
                </thead>
                <tbody>
                @foreach($themes as $theme)
                    <tr>
                        <td>
                            <div class="title">{{ $theme->name }}</div>
                            <div class="meta">{{ $theme->slug }}</div>
                        </td>
                        <td>{{ $theme->videos_count }}</td>
                        <td>{{ $theme->playlists_count }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.themes.update', $theme) }}" class="inline-form">
                                @csrf
                                @method('PUT')
                                <input type="text" name="name" value="{{ $theme->name }}" maxlength="120" style="width:150px" aria-label="Theme name">
                                <input type="text" name="description" value="{{ $theme->description }}" maxlength="500" placeholder="Description (optional)" style="width:200px" aria-label="Description">
                                <input type="number" name="sort_order" value="{{ $theme->sort_order }}" min="0" max="9999" style="width:76px" aria-label="Order">
                                <label class="check"><input type="checkbox" name="is_active" value="1" @checked($theme->is_active)> Active</label>
                                <button type="submit" class="btn ghost small">Save</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
