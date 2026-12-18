@extends('public.layout')

@section('title', $theme->name.' | Kipanya Tell A Vision')
@section('description', $theme->description ?: 'Watch the '.$theme->name.' series from Kipanya Tell A Vision.')

@section('content')
    @php
        $color = $theme->color ?: '#e3ae28';
        $latest = $theme->videos->first();
        $sort = request()->query('sort', 'newest');
        $sorted = match ($sort) {
            'oldest' => $theme->videos->sortBy('published_at'),
            'views' => $theme->videos->sortByDesc('view_count'),
            default => $theme->videos,
        };
    @endphp

    <section class="relative overflow-hidden border-b" style="background: color-mix(in oklch, {{ $color }}, transparent 86%)">
        <span class="absolute inset-x-0 top-0 h-1.5" style="background: {{ $color }}"></span>
        <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 space-y-5 py-12">
            <a class="group/button inline-flex shrink-0 items-center justify-center border border-transparent bg-clip-padding text-sm font-medium whitespace-nowrap transition-all outline-none select-none hover:bg-muted hover:text-foreground h-8 gap-1 rounded-[min(var(--radius-md),10px)] px-2.5 -ml-2 cursor-pointer" href="{{ route('public.themes.index') }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-left" aria-hidden="true"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
                All themes
            </a>
            <p class="font-mono text-[11px] font-semibold tracking-[0.2em] uppercase" style="color: {{ $color }}">{{ $theme->kicker ?: $theme->name }}</p>
            <h1 class="font-display text-6xl tracking-wide uppercase sm:text-7xl">{{ $theme->name }}</h1>
            <p class="max-w-2xl text-lg text-muted-foreground">{{ $theme->description }}</p>
            <div class="flex flex-wrap items-center gap-4">
                @if ($latest)
                    <a class="group/button inline-flex shrink-0 items-center justify-center rounded-md border border-transparent bg-clip-padding text-sm font-medium whitespace-nowrap transition-all outline-none select-none bg-primary text-primary-foreground hover:bg-primary/80 h-10 gap-1.5 px-2.5 cursor-pointer" href="{{ route('public.watch', $latest->youtube_id) }}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-play fill-current" aria-hidden="true"><path d="M5 5a2 2 0 0 1 3.008-1.728l11.997 6.998a2 2 0 0 1 .003 3.458l-12 7A2 2 0 0 1 5 19z"/></svg>
                        Play latest
                    </a>
                @endif
                <span class="text-sm font-medium">{{ $theme->videos->count() }} episodes</span>
            </div>
        </div>
    </section>

    <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 space-y-6 py-12">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="font-display text-3xl tracking-wide uppercase">Episodes</h2>
            <div class="inline-flex w-fit items-center justify-center rounded-lg bg-muted p-[3px] text-muted-foreground">
                @foreach (['newest' => 'Newest', 'oldest' => 'Oldest', 'views' => 'Most viewed'] as $key => $label)
                    <a class="inline-flex h-8 items-center justify-center gap-1.5 rounded-md px-3 text-sm font-medium whitespace-nowrap transition-all {{ $sort === $key ? 'bg-background text-foreground shadow-sm' : 'text-foreground/60 hover:text-foreground' }}" href="{{ route('public.themes.show', [$theme, 'sort' => $key]) }}">{{ $label }}</a>
                @endforeach
            </div>
        </div>
        <div class="grid grid-cols-1 gap-x-5 gap-y-8 sm:grid-cols-2 lg:grid-cols-4">
            @forelse ($sorted as $video)
                @include('public.partials.video-card', ['video' => $video])
            @empty
                <p class="text-muted-foreground">No episodes in this theme yet.</p>
            @endforelse
        </div>
    </div>
@endsection
