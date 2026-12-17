@extends('admin.layout')

@section('title', $theme->name)
@section('heading', $theme->name)
@section('sub', $theme->description)

@section('actions')
    <button type="button" class="btn" data-open-dialog="add-videos">{!! \App\Support\Icon::plus() !!} Add videos</button>
    <button type="button" class="btn" data-open-dialog="edit-theme">{!! \App\Support\Icon::pencil() !!} Edit</button>
@endsection

@section('content')
    <div class="stack stack-6">
        <a href="{{ route('admin.themes.index') }}" class="link-arrow" style="align-self:flex-start;">
            <span style="display:inline-flex; transform:rotate(180deg);">{!! \App\Support\Icon::arrowRight() !!}</span> All themes
        </a>

        <div>
            <p class="font-mono" style="font-size:11px; letter-spacing:.2em; text-transform:uppercase; color:var(--primary);">
                THEME · {{ $theme->videos_count }} {{ strtoupper(\Illuminate\Support\Str::plural('video', $theme->videos_count)) }}
            </p>
            <p class="muted" style="font-size:14px; margin-top:.5rem;">{{ $theme->description }}</p>
        </div>

        <div class="theme-video-grid">
            @forelse ($theme->videos as $video)
                <div class="theme-video-card">
                    <a href="{{ $video->watch_url }}" target="_blank" rel="noreferrer" class="thumb-link" style="width:100%;">
                        <img src="{{ $video->thumbnail_url ?: 'https://i.ytimg.com/vi/'.$video->youtube_id.'/hqdefault.jpg' }}" alt="" loading="lazy">
                        <span class="thumb-overlay">{!! \App\Support\Icon::play() !!}</span>
                    </a>
                    <div style="padding:.75rem; display:grid; gap:.25rem;">
                        <p class="video-title" style="font-size:13px;">{{ $video->title }}</p>
                        <p class="muted" style="font-size:12px;">{{ $video->published_at?->format('M j, Y') }}</p>
                    </div>
                </div>
            @empty
                <div class="empty" style="grid-column:1/-1;">No videos in this theme yet. Use “Add videos” to include some.</div>
            @endforelse
        </div>
    </div>

    {{-- Add videos dialog --}}
    <dialog id="add-videos">
        <div class="dialog wide">
            <div class="dialog-head">
                <h2 class="dialog-title">Add videos</h2>
                <p class="dialog-desc">Choose videos to include in {{ $theme->name }}.</p>
            </div>
            <form method="POST" action="{{ route('admin.themes.videos', $theme) }}" class="dialog-body">
                @csrf
                <div class="choice-list">
                    @forelse ($allVideos as $video)
                        <label class="choice">
                            <input type="checkbox" name="video_ids[]" value="{{ $video->id }}" @checked($video->theme_id === $theme->id)>
                            <span style="overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">{{ $video->title }}</span>
                        </label>
                    @empty
                        <p class="muted">No videos available yet.</p>
                    @endforelse
                </div>
                <div class="dialog-foot">
                    <button type="button" class="btn btn-ghost" data-close-dialog>Cancel</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
            <button type="button" class="sr-only" data-close-dialog>Close</button>
        </div>
    </dialog>

    {{-- Edit theme dialog --}}
    <dialog id="edit-theme">
        <div class="dialog">
            <div class="dialog-head">
                <h2 class="dialog-title">Edit theme</h2>
                <p class="dialog-desc">Changes show on your visitor site.</p>
            </div>
            <form method="POST" action="{{ route('admin.themes.update', $theme) }}" class="dialog-body">
                @csrf
                @method('PATCH')
                <label class="field">
                    Name
                    <input type="text" name="name" value="{{ $theme->name }}" required>
                </label>
                <label class="field">
                    Description
                    <textarea name="description" rows="5">{{ $theme->description }}</textarea>
                </label>
                <label class="field">
                    Color
                    <input type="color" name="color" value="{{ $theme->color ?: '#f2b632' }}">
                </label>
                <div class="dialog-foot">
                    <button type="button" class="btn btn-ghost" data-close-dialog>Cancel</button>
                    <button type="submit" class="btn btn-primary">Save changes</button>
                </div>
            </form>
            <button type="button" class="sr-only" data-close-dialog>Close</button>
        </div>
    </dialog>
@endsection
