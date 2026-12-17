@extends('admin.layout')

@section('title', 'Themes')
@section('heading', 'Themes')
@section('sub', 'Group videos into series and topics for your visitors.')

@section('actions')
    <button type="button" class="btn" data-open-dialog="new-theme">{!! \App\Support\Icon::plus() !!} New theme</button>
@endsection

@section('content')
    <div class="theme-grid">
        @foreach ($themes as $theme)
            @php
                $color = $theme->color ?: '#f2b632';
                $collage = $theme->videos->take(3);
            @endphp
            <a href="{{ route('admin.themes.show', $theme) }}" class="theme-card">
                <div class="collage">
                    <div class="collage-stripe" style="background: {{ $color }}"></div>
                    @forelse ($collage as $video)
                        <img src="{{ $video->thumbnail_url ?: 'https://i.ytimg.com/vi/'.$video->youtube_id.'/hqdefault.jpg' }}" alt="" loading="lazy">
                    @empty
                        @for ($i = 0; $i < 3; $i++)
                            <div style="background: color-mix(in oklch, {{ $color }}, transparent 82%);"></div>
                        @endfor
                    @endforelse
                </div>
                <div class="theme-body">
                    <div class="theme-name-row">
                        <span class="theme-dot" style="background: {{ $color }}; color: {{ $color }}"></span>
                        <h3 class="theme-name">{{ $theme->name }}</h3>
                    </div>
                    <p class="theme-desc">{{ $theme->description }}</p>
                    <p class="theme-count">{!! \App\Support\Icon::film() !!} {{ $theme->videos_count }} {{ \Illuminate\Support\Str::plural('video', $theme->videos_count) }}</p>
                </div>
            </a>
        @endforeach
    </div>

    {{-- New theme dialog --}}
    <dialog id="new-theme">
        <div class="dialog">
            <div class="dialog-head">
                <h2 class="dialog-title">New theme</h2>
                <p class="dialog-desc">Create a group for your videos to appear under.</p>
            </div>
            <form method="POST" action="{{ route('admin.themes.store') }}" class="dialog-body">
                @csrf
                <label class="field">
                    Name
                    <input type="text" name="name" placeholder="e.g. Kalamu" required>
                </label>
                <label class="field">
                    Description
                    <textarea name="description" rows="4" placeholder="What is this theme about?"></textarea>
                </label>
                <div class="dialog-foot">
                    <button type="button" class="btn btn-ghost" data-close-dialog>Cancel</button>
                    <button type="submit" class="btn btn-primary">Create theme</button>
                </div>
            </form>
            <button type="button" class="sr-only" data-close-dialog>Close</button>
        </div>
    </dialog>
@endsection
