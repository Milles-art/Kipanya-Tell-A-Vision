@extends('public.layout')

@section('title', 'Trending | Kipanya Tell A Vision')
@section('description', 'The Kipanya Tell A Vision episodes people keep coming back to, ranked by views.')

@section('content')
    @php
        $leader = $videos->first();
        $rest = $videos->slice(1);
    @endphp
    <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 space-y-8 py-14">
        <div class="space-y-3">
            <p class="font-mono text-[11px] font-semibold tracking-[0.2em] text-primary uppercase">Vinavyotazamwa zaidi</p>
            <h1 class="font-display text-5xl tracking-wide uppercase sm:text-6xl">Trending</h1>
            <p class="max-w-xl text-lg text-muted-foreground">The episodes people keep coming back to, ranked by views.</p>
        </div>

        <dl class="grid gap-3 sm:grid-cols-3">
            <div class="rounded-xl border bg-card p-4">
                <dt class="font-mono text-[10px] tracking-[0.2em] text-muted-foreground uppercase">Views on this chart</dt>
                <dd class="truncate pt-1 font-display text-3xl tracking-wide">{{ \App\Support\Format::views($stats['views']) }}</dd>
            </div>
            <div class="rounded-xl border bg-card p-4">
                <dt class="font-mono text-[10px] tracking-[0.2em] text-muted-foreground uppercase">Episodes ranked</dt>
                <dd class="truncate pt-1 font-display text-3xl tracking-wide">{{ $stats['ranked'] }}</dd>
            </div>
            <div class="rounded-xl border bg-card p-4">
                <dt class="font-mono text-[10px] tracking-[0.2em] text-muted-foreground uppercase">Top theme</dt>
                <dd class="truncate pt-1 font-display text-3xl tracking-wide">{{ $stats['topTheme'] }}</dd>
            </div>
        </dl>

        <div class="flex flex-wrap gap-2">
            <a class="cursor-pointer rounded-full border px-4 py-1.5 text-sm font-medium transition {{ $themeSlug === '' ? 'border-foreground bg-foreground text-background' : 'bg-card hover:border-foreground/40' }}" href="{{ route('public.trending') }}">All themes</a>
            @foreach ($themes as $theme)
                <a class="cursor-pointer rounded-full border px-4 py-1.5 text-sm font-medium transition {{ $themeSlug === $theme->slug ? 'border-foreground bg-foreground text-background' : 'bg-card hover:border-foreground/40' }}" href="{{ route('public.trending', ['theme' => $theme->slug]) }}">{{ $theme->name }}</a>
            @endforeach
        </div>

        @if ($leader)
            <a class="group grid cursor-pointer overflow-hidden rounded-2xl bg-sidebar text-sidebar-foreground md:grid-cols-[1.3fr_1fr]" href="{{ route('public.watch', $leader->youtube_id) }}">
                <div class="relative aspect-video overflow-hidden">
                    <img alt="{{ $leader->title }}" class="size-full object-cover transition duration-700 group-hover:scale-105" src="{{ $leader->thumbnail_url ?: 'https://i.ytimg.com/vi/'.$leader->youtube_id.'/maxresdefault.jpg' }}"/>
                    <span class="absolute bottom-0 left-3 font-display text-[120px] leading-none text-white drop-shadow-[0_4px_12px_rgba(0,0,0,0.7)]">1</span>
                </div>
                <div class="flex flex-col justify-center gap-3 p-6 sm:p-8">
                    <p class="font-mono text-[11px] tracking-[0.2em] text-sidebar-primary uppercase">{{ $leader->theme?->name ?? 'Kipanya' }}</p>
                    <h2 class="font-display text-3xl tracking-wide break-words uppercase sm:text-4xl">{{ $leader->title }}</h2>
                    <p class="text-sm text-sidebar-foreground/75">{{ \App\Support\Format::views($leader->view_count) }} views · {{ $leader->published_at?->format('M j, Y') }}</p>
                    <span class="inline-flex w-fit h-9 items-center justify-center gap-1.5 rounded-md bg-sidebar-primary px-3 text-sm font-medium text-primary-foreground">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-play fill-current" aria-hidden="true"><path d="M5 5a2 2 0 0 1 3.008-1.728l11.997 6.998a2 2 0 0 1 .003 3.458l-12 7A2 2 0 0 1 5 19z"/></svg>
                        Watch number one
                    </span>
                </div>
            </a>
        @endif

        <ol class="divide-y rounded-2xl border bg-card">
            @foreach ($rest as $video)
                <li>
                    <a class="flex cursor-pointer items-center gap-4 p-3 transition hover:bg-muted/60 sm:p-4" href="{{ route('public.watch', $video->youtube_id) }}">
                        <span class="w-10 shrink-0 text-center font-display text-3xl text-muted-foreground">{{ $loop->iteration + 1 }}</span>
                        <img alt="" class="aspect-video w-28 shrink-0 rounded-md object-cover sm:w-36" loading="lazy" src="{{ $video->thumbnail_url ?: 'https://i.ytimg.com/vi/'.$video->youtube_id.'/hqdefault.jpg' }}"/>
                        <div class="min-w-0 flex-1">
                            <p class="font-mono text-[10px] tracking-wider text-muted-foreground uppercase">{{ $video->theme?->name ?? 'Kipanya' }}</p>
                            <p class="line-clamp-2 font-semibold break-words">{{ $video->title }}</p>
                            <p class="text-xs text-muted-foreground">{{ $video->published_at?->format('M j, Y') }}</p>
                        </div>
                        <span class="hidden shrink-0 font-display text-2xl tracking-wide sm:block">{{ \App\Support\Format::views($video->view_count) }}</span>
                    </a>
                </li>
            @endforeach
        </ol>

        @if ($videos->isEmpty())
            <p class="text-muted-foreground">No videos in this theme yet.</p>
        @endif
    </div>
@endsection
