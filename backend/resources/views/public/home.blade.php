@extends('public.layout')

@section('title', 'Kipanya Tell A Vision | Watch, organized by theme')
@section('description', 'Every episode from Kipanya Tell A Vision, sorted by theme and played right here. Follow the stories you love and join the conversation.')

@section('content')
    @php
        $heroTheme = $featured?->theme;
        $heroColor = $heroTheme?->color ?: '#e3ae28';
    @endphp

    {{-- Hero --}}
    <section class="relative overflow-hidden border-b">
        <div class="pointer-events-none absolute -top-32 -left-32 size-[520px] rounded-full bg-primary/10 blur-3xl"></div>
        <div class="pointer-events-none absolute -right-24 bottom-0 size-[420px] rounded-full bg-accent/20 blur-3xl"></div>
        <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 relative grid gap-10 py-12 lg:grid-cols-[1fr_1.1fr] lg:py-20">
            <div class="flex flex-col justify-center space-y-7">
                <span class="inline-flex w-fit items-center gap-2 rounded-full border bg-card px-3 py-1 font-mono text-[11px] tracking-[0.15em] uppercase">
                    <span class="size-2 rounded-full bg-primary"></span>
                    Featured · {{ $heroTheme?->name ?? 'Kipanya' }}
                </span>
                <h1 class="font-display text-5xl leading-[0.95] tracking-wide text-balance uppercase sm:text-6xl xl:text-7xl">
                    <span class="block">Watch the story.</span>
                    <span class="block text-primary">Join the conversation.</span>
                </h1>
                <p class="max-w-lg text-lg text-muted-foreground">Every episode from Kipanya Tell A Vision, sorted by theme and played right here. Follow the stories you love and join the conversation.</p>
                <div class="flex flex-wrap gap-3">
                    @if ($featured)
                        <a class="inline-flex h-10 shrink-0 items-center justify-center gap-1.5 rounded-md bg-primary px-6 text-sm font-medium text-primary-foreground transition hover:bg-primary/80" href="{{ route('public.watch', $featured->youtube_id) }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-play fill-current" aria-hidden="true"><path d="M5 5a2 2 0 0 1 3.008-1.728l11.997 6.998a2 2 0 0 1 .003 3.458l-12 7A2 2 0 0 1 5 19z"/></svg>
                            Watch now
                        </a>
                    @endif
                    <a class="inline-flex h-10 shrink-0 items-center justify-center rounded-md bg-secondary px-6 text-sm font-medium text-secondary-foreground transition hover:bg-secondary/90" href="{{ route('public.themes.index') }}">Browse themes</a>
                </div>
                <dl class="flex gap-8 pt-2">
                    <div>
                        <dt class="font-mono text-[10px] tracking-[0.2em] text-muted-foreground uppercase">Subscribers</dt>
                        <dd class="font-display text-3xl tracking-wide">16K</dd>
                    </div>
                    <div>
                        <dt class="font-mono text-[10px] tracking-[0.2em] text-muted-foreground uppercase">Videos</dt>
                        <dd class="font-display text-3xl tracking-wide">{{ $counts['videos'] }}</dd>
                    </div>
                    <div>
                        <dt class="font-mono text-[10px] tracking-[0.2em] text-muted-foreground uppercase">Themes</dt>
                        <dd class="font-display text-3xl tracking-wide">{{ $counts['themes'] }}</dd>
                    </div>
                </dl>
            </div>
            <div class="space-y-3">
                @if ($featured)
                    <a class="group relative block aspect-video cursor-pointer overflow-hidden rounded-xl bg-sidebar shadow-2xl ring-1 ring-black/10" href="{{ route('public.watch', $featured->youtube_id) }}">
                        <img alt="{{ $featured->title }}" class="size-full object-cover transition-transform duration-700 group-hover:scale-105" src="{{ $featured->thumbnail_url ?: 'https://i.ytimg.com/vi/'.$featured->youtube_id.'/maxresdefault.jpg' }}"/>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/20 to-transparent"></div>
                        <span class="absolute top-1/2 left-1/2 grid size-16 -translate-1/2 place-items-center rounded-full bg-primary text-white shadow-xl transition group-hover:scale-110">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-play size-7 fill-current" aria-hidden="true"><path d="M5 5a2 2 0 0 1 3.008-1.728l11.997 6.998a2 2 0 0 1 .003 3.458l-12 7A2 2 0 0 1 5 19z"/></svg>
                        </span>
                        <div class="absolute inset-x-0 bottom-0 space-y-1 p-5 text-white">
                            <p class="font-mono text-[11px] tracking-[0.2em] uppercase" style="color: {{ $heroColor }}">{{ $heroTheme?->name ?? 'Kipanya' }}</p>
                            <p class="font-display text-2xl tracking-wide uppercase sm:text-3xl">{{ $featured->title }}</p>
                            <p class="text-sm text-white/80">{{ \App\Support\Format::views($featured->view_count) }} views</p>
                        </div>
                    </a>
                @endif
                <div class="grid grid-cols-3 gap-3">
                    @foreach ($latest->take(3) as $item)
                        <div style="transform:translateY(12px)">
                            <a class="group block cursor-pointer space-y-1.5" href="{{ route('public.watch', $item->youtube_id) }}">
                                <div class="relative aspect-video overflow-hidden rounded-md bg-muted">
                                    <img alt="" class="size-full object-cover transition group-hover:scale-105" src="{{ $item->thumbnail_url ?: 'https://i.ytimg.com/vi/'.$item->youtube_id.'/hqdefault.jpg' }}"/>
                                    <span class="absolute right-1.5 bottom-1.5 grid size-5 place-items-center rounded bg-primary text-primary-foreground" title="Video">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-play size-2.5 fill-current" aria-hidden="true"><path d="M5 5a2 2 0 0 1 3.008-1.728l11.997 6.998a2 2 0 0 1 .003 3.458l-12 7A2 2 0 0 1 5 19z"/></svg>
                                    </span>
                                </div>
                                <p class="line-clamp-2 text-xs font-semibold break-words">{{ $item->title }}</p>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Ticker --}}
    <div class="overflow-hidden border-b bg-primary py-3 text-primary-foreground">
        <div class="flex w-max gap-8 font-display text-xl tracking-wide whitespace-nowrap uppercase">
            @foreach ($shelves as $theme)
                <span class="flex items-center gap-8">{{ $theme->name }} <span class="text-accent">✦</span></span>
            @endforeach
            @foreach ($shelves as $theme)
                <span class="flex items-center gap-8">{{ $theme->name }} <span class="text-accent">✦</span></span>
            @endforeach
            @foreach ($shelves as $theme)
                <span class="flex items-center gap-8">{{ $theme->name }} <span class="text-accent">✦</span></span>
            @endforeach
        </div>
    </div>

    {{-- New uploads --}}
    <section class="py-16">
        <div class="mx-auto w-full max-w-7xl px-4 sm:px-6">
            <div class="flex items-end justify-between gap-4 pb-6">
                <div class="space-y-2">
                    <p class="font-mono text-[11px] font-semibold tracking-[0.2em] text-primary uppercase">Fresh from YouTube</p>
                    <h2 class="font-display text-4xl tracking-wide uppercase sm:text-5xl">New uploads</h2>
                </div>
                <a class="inline-flex h-9 shrink-0 items-center justify-center gap-1.5 rounded-md px-2.5 text-sm font-medium transition hover:bg-muted hover:text-foreground" href="{{ route('public.themes.index') }}">
                    All themes
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                </a>
            </div>
            <div class="grid grid-cols-1 gap-x-5 gap-y-8 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($latest as $video)
                    @include('public.partials.video-card', ['video' => $video])
                @endforeach
            </div>
        </div>
    </section>

    {{-- Watch by theme --}}
    <section class="border-t bg-card/50 py-16">
        <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 space-y-14">
            <div class="flex items-end justify-between gap-4 pb-6">
                <div class="space-y-2">
                    <p class="font-mono text-[11px] font-semibold tracking-[0.2em] text-primary uppercase">Not a feed. A channel with chapters.</p>
                    <h2 class="font-display text-4xl tracking-wide uppercase sm:text-5xl">Watch by theme</h2>
                </div>
                <a class="inline-flex h-9 shrink-0 items-center justify-center gap-1.5 rounded-md px-2.5 text-sm font-medium transition hover:bg-muted hover:text-foreground" href="{{ route('public.themes.index') }}">
                    See all themes
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                </a>
            </div>

            @foreach ($shelves as $theme)
                @php $themeColor = $theme->color ?: '#e3ae28'; @endphp
                <div class="space-y-10">
                    <div class="grid gap-6 lg:grid-cols-[320px_1fr]">
                        <div class="space-y-3">
                            <p class="font-mono text-[11px] font-semibold tracking-[0.2em] uppercase" style="color: {{ $themeColor }}">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }} · {{ $theme->kicker ?: $theme->name }}</p>
                            <h3 class="font-display text-4xl tracking-wide uppercase">{{ $theme->name }}</h3>
                            <p class="text-muted-foreground">{{ $theme->description }}</p>
                            <p class="text-sm font-medium">{{ $theme->videos_count }} episodes</p>
                            <a class="inline-flex h-8 shrink-0 items-center justify-center gap-1 rounded-[min(var(--radius-md),10px)] bg-secondary px-2.5 text-sm font-medium text-secondary-foreground transition hover:bg-secondary/90" href="{{ route('public.themes.show', $theme) }}">
                                See all {{ $theme->videos_count }}
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                            </a>
                        </div>
                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
                            @foreach ($theme->videos->take(3) as $video)
                                @include('public.partials.video-card', ['video' => $video])
                            @endforeach
                        </div>
                    </div>
                </div>

                @if ($loop->iteration === 4 && $top->isNotEmpty())
                    <div class="rounded-2xl bg-sidebar p-6 text-sidebar-foreground sm:p-8">
                        <div class="flex items-end justify-between gap-4 pb-6">
                            <div class="space-y-2">
                                <p class="font-mono text-[11px] tracking-[0.2em] text-sidebar-primary uppercase">Most watched</p>
                                <h2 class="font-display text-3xl tracking-wide uppercase sm:text-4xl">What Tanzania is watching.</h2>
                            </div>
                            <a class="flex shrink-0 items-center gap-1 text-sm font-medium text-sidebar-foreground/80 hover:text-white" href="{{ route('public.trending') }}">
                                Full chart
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right size-4" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                            </a>
                        </div>
                        <ol class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
                            @foreach ($top as $video)
                                <li>
                                    <a class="group block cursor-pointer space-y-2" href="{{ route('public.watch', $video->youtube_id) }}">
                                        <div class="relative aspect-video overflow-hidden rounded-md">
                                            <img alt="" class="size-full object-cover transition group-hover:scale-105" src="{{ $video->thumbnail_url ?: 'https://i.ytimg.com/vi/'.$video->youtube_id.'/hqdefault.jpg' }}"/>
                                            <span class="absolute bottom-0 left-1 font-display text-5xl text-white drop-shadow-[0_2px_6px_rgba(0,0,0,0.8)]">{{ $loop->iteration }}</span>
                                        </div>
                                        <p class="font-mono text-[10px] tracking-wider text-sidebar-foreground/65 uppercase">{{ $video->theme?->name ?? 'Kipanya' }} · {{ \App\Support\Format::views($video->view_count) }} views</p>
                                        <p class="line-clamp-2 text-sm font-semibold break-words">{{ $video->title }}</p>
                                    </a>
                                </li>
                            @endforeach
                        </ol>
                    </div>
                @endif
            @endforeach
        </div>
    </section>
@endsection
