@extends('admin.layout')

@section('title', 'Videos')
@section('heading', 'Videos')
@section('sub', 'Choose what visitors see. Hide, feature, or edit any video.')

@section('actions')
    <button type="button" class="btn" data-open-dialog="add-video">{!! \App\Support\Icon::plus() !!} Add by link</button>
    <form method="POST" action="{{ route('admin.sync.store') }}">
        @csrf
        <button type="submit" class="btn btn-primary">{!! \App\Support\Icon::refresh() !!} Sync now</button>
    </form>
@endsection

@section('content')
    <div class="stack stack-6">
        {{-- Status tabs --}}
        <div class="tabs" role="tablist" aria-label="Video status">
            @foreach (['all' => 'All', 'visible' => 'Visible', 'featured' => 'Featured', 'hidden' => 'Hidden'] as $key => $label)
                <a href="{{ route('admin.videos.index', $key === 'all' ? [] : ['status' => $key]) }}"
                   class="tab {{ $filters['status'] === $key ? 'active' : '' }}" role="tab"
                   aria-selected="{{ $filters['status'] === $key ? 'true' : 'false' }}">{{ $label }}</a>
            @endforeach
        </div>

        {{-- Video rows --}}
        <div class="video-list">
            @forelse ($videos as $video)
                <div class="video-row">
                    <a href="{{ $video->watch_url }}" target="_blank" rel="noreferrer" class="thumb-link">
                        <img src="{{ $video->thumbnail_url ?: 'https://i.ytimg.com/vi/'.$video->youtube_id.'/hqdefault.jpg' }}" alt="" loading="lazy">
                        <span class="thumb-overlay">{!! \App\Support\Icon::play() !!}</span>
                    </a>

                    <div class="video-info">
                        <p class="video-title">{{ $video->title }}</p>
                        <div class="video-meta">
                            <span>{{ $video->published_at?->format('M j, Y') }}</span>
                            <span>· {{ number_format($video->view_count) }} views</span>
                            @if ($video->is_short) <span class="badge badge-short">Short</span> @endif
                            @if ($video->is_featured) <span class="badge badge-featured">Featured</span> @endif
                            @if (! $video->is_active) <span class="badge badge-hidden">Hidden</span> @endif
                        </div>
                    </div>

                    <div class="row-actions">
                        {{-- Quick feature toggle --}}
                        <form method="POST" action="{{ route('admin.videos.feature', $video) }}">
                            @csrf
                            <button type="submit" class="btn-icon {{ $video->is_featured ? 'is-on' : '' }}" aria-label="Feature" title="Feature">{!! \App\Support\Icon::star() !!}</button>
                        </form>

                        {{-- Quick hide toggle --}}
                        <form method="POST" action="{{ route('admin.videos.hide', $video) }}">
                            @csrf
                            <button type="submit" class="btn-icon {{ $video->is_active ? '' : 'is-on' }}" aria-label="Hide" title="Hide">{!! \App\Support\Icon::eyeOff() !!}</button>
                        </form>

                        {{-- More actions menu --}}
                        <div class="menu-wrap">
                            <button type="button" class="btn-icon" aria-label="More actions" title="More actions">{!! \App\Support\Icon::more() !!}</button>
                            <div class="dropdown-menu" role="menu">
                                <button type="button" class="menu-item" role="menuitem" data-open-dialog="edit-video-{{ $video->id }}">{!! \App\Support\Icon::pencil() !!} Edit details</button>
                                <button type="button" class="menu-item" role="menuitem" data-open-dialog="themes-video-{{ $video->id }}">{!! \App\Support\Icon::shapes() !!} Themes</button>
                                <div class="menu-separator"></div>
                                <form method="POST" action="{{ route('admin.videos.feature', $video) }}">
                                    @csrf
                                    <button type="submit" class="menu-item" role="menuitem">{!! \App\Support\Icon::star() !!} {{ $video->is_featured ? 'Unfeature' : 'Feature' }}</button>
                                </form>
                                <form method="POST" action="{{ route('admin.videos.hide', $video) }}">
                                    @csrf
                                    <button type="submit" class="menu-item" role="menuitem">{!! \App\Support\Icon::eyeOff() !!} {{ $video->is_active ? 'Hide from site' : 'Show on site' }}</button>
                                </form>
                                <div class="menu-separator"></div>
                                <form method="POST" action="{{ route('admin.videos.destroy', $video) }}" onsubmit="return confirm('Remove this video from the site?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="menu-item danger" role="menuitem">{!! \App\Support\Icon::trash() !!} Remove</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Edit video dialog --}}
                <dialog id="edit-video-{{ $video->id }}">
                    <div class="dialog">
                        <div class="dialog-head">
                            <h2 class="dialog-title">Edit video</h2>
                            <p class="dialog-desc">Changes show on your site only. Your edits stay even after new syncs.</p>
                        </div>
                        <form method="POST" action="{{ route('admin.videos.update', $video) }}" class="dialog-body">
                            @csrf
                            @method('PATCH')
                            <label class="field">
                                Title
                                <input type="text" name="title" value="{{ $video->title }}" required>
                            </label>
                            <label class="field">
                                Description
                                <textarea name="description" rows="5">{{ $video->description }}</textarea>
                            </label>
                            <div class="dialog-foot">
                                <button type="button" class="btn btn-ghost" data-close-dialog>Cancel</button>
                                <button type="submit" class="btn btn-primary">Save changes</button>
                            </div>
                        </form>
                        <button type="button" class="sr-only" data-close-dialog>Close</button>
                    </div>
                </dialog>

                {{-- Themes assignment dialog --}}
                <dialog id="themes-video-{{ $video->id }}">
                    <div class="dialog">
                        <div class="dialog-head">
                            <h2 class="dialog-title">Themes</h2>
                            <p class="dialog-desc">Choose where this video appears on your site.</p>
                        </div>
                        <form method="POST" action="{{ route('admin.videos.update', $video) }}" class="dialog-body">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="title" value="{{ $video->title }}">
                            <div class="choice-list">
                                <label class="choice">
                                    <input type="radio" name="theme_id" value="" @checked(! $video->theme_id)> No theme
                                </label>
                                @foreach ($themes as $theme)
                                    <label class="choice">
                                        <input type="radio" name="theme_id" value="{{ $theme->id }}" @checked($video->theme_id === $theme->id)>
                                        {{ $theme->name }}
                                        <span class="count">{{ $theme->videos_count ?? '' }}</span>
                                    </label>
                                @endforeach
                            </div>
                            <div class="dialog-foot">
                                <button type="button" class="btn btn-ghost" data-close-dialog>Cancel</button>
                                <button type="submit" class="btn btn-primary">Save</button>
                            </div>
                        </form>
                        <button type="button" class="sr-only" data-close-dialog>Close</button>
                    </div>
                </dialog>
            @empty
                <div class="empty">No videos match this filter.</div>
            @endforelse
        </div>

        @if ($videos->hasPages())
            <div class="pager">
                <span>{{ $videos->total() }} videos · page {{ $videos->currentPage() }} of {{ $videos->lastPage() }}</span>
                <div class="pager-links">
                    @if ($videos->hasMorePages())
                        <a class="btn" href="{{ $videos->nextPageUrl() }}">Load more {!! \App\Support\Icon::arrowRight() !!}</a>
                    @else
                        <span class="muted">All videos loaded</span>
                    @endif
                </div>
            </div>
        @endif
    </div>

    {{-- Add a YouTube video dialog (shared) --}}
    <dialog id="add-video">
        <div class="dialog">
            <div class="dialog-head">
                <h2 class="dialog-title">Add a YouTube video</h2>
                <p class="dialog-desc">Use this for older videos or videos from other channels.</p>
            </div>
            <form method="POST" action="{{ route('admin.videos.add-link') }}" class="dialog-body">
                @csrf
                <label class="field">
                    Video link
                    <input type="url" name="video_link" placeholder="https://www.youtube.com/watch?v=…" required>
                </label>
                <div class="dialog-foot">
                    <button type="button" class="btn btn-ghost" data-close-dialog>Cancel</button>
                    <button type="submit" class="btn btn-primary">Add video</button>
                </div>
            </form>
            <button type="button" class="sr-only" data-close-dialog>Close</button>
        </div>
    </dialog>
@endsection
