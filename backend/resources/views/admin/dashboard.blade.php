@extends('admin.layout')

@section('title', 'Dashboard')
@section('heading', 'Karibu, Kipanya')
@section('sub', 'New uploads on your YouTube channel appear here automatically.')

@section('actions')
    <form method="POST" action="{{ route('admin.sync.store') }}">
        @csrf
        <button type="submit" class="btn btn-primary">{!! \App\Support\Icon::refresh() !!} Sync now</button>
    </form>
@endsection

@section('content')
    {{-- Auto-sync status card (blur orb + scanlines reproduced in layout CSS). --}}
    <div class="sync-card">
        <div class="sync-inner">
            <div>
                <div class="sync-eyebrow"><span class="pulse-dot"></span> Auto-sync on · every hour</div>
                <p class="sync-title font-display">
                    @if ($lastSync)
                        Last checked {{ $lastSync->created_at->diffForHumans() }}
                    @else
                        Waiting for the first check
                    @endif
                </p>
                <p class="sync-sub">{!! \App\Support\Icon::check() !!} Checked {{ min(15, $stats['total']) }} latest videos</p>
            </div>
            <div class="sync-feed">
                {!! \App\Support\Icon::youtube() !!}
                <div>
                    <p class="feed-name">YouTube channel feed</p>
                    <p class="feed-note">{!! \App\Support\Icon::rss() !!} Free, no API key</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Stat cards --}}
    <div class="stat-grid">
        <div class="stat-card">
            <div class="stat-head">
                <span class="stat-label">Videos on site</span>
                {!! \App\Support\Icon::film('icon stat-icon') !!}
            </div>
            <p class="stat-value font-display">{{ $stats['total'] }}</p>
        </div>
        <div class="stat-card">
            <div class="stat-head">
                <span class="stat-label">Featured</span>
                {!! \App\Support\Icon::star('icon stat-icon') !!}
            </div>
            <p class="stat-value font-display">{{ $stats['featured'] }}</p>
        </div>
        <div class="stat-card">
            <div class="stat-head">
                <span class="stat-label">Hidden</span>
                {!! \App\Support\Icon::eyeOff('icon stat-icon') !!}
            </div>
            <p class="stat-value font-display">{{ $stats['hidden'] }}</p>
        </div>
    </div>

    {{-- Latest uploads --}}
    <section class="section">
        <div class="section-head">
            <h2 class="section-title font-display">Latest uploads</h2>
            <a href="{{ route('admin.videos.index') }}" class="link-arrow">All videos {!! \App\Support\Icon::arrowRight() !!}</a>
        </div>
        <div class="video-list">
            @forelse ($recent as $video)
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
                        <form method="POST" action="{{ route('admin.videos.feature', $video) }}">
                            @csrf
                            <button type="submit" class="btn-icon {{ $video->is_featured ? 'is-on' : '' }}" aria-label="Feature" title="Feature">{!! \App\Support\Icon::star() !!}</button>
                        </form>
                        <form method="POST" action="{{ route('admin.videos.hide', $video) }}">
                            @csrf
                            <button type="submit" class="btn-icon {{ $video->is_active ? '' : 'is-on' }}" aria-label="Hide" title="Hide">{!! \App\Support\Icon::eyeOff() !!}</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="empty">No videos yet. Run a sync to import them.</div>
            @endforelse
        </div>
    </section>
@endsection
