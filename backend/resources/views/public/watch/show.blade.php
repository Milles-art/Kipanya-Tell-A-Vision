@extends('public.layout')

@section('title', $video->title.' | Kipanya Tell A Vision')
@section('description', \Illuminate\Support\Str::limit(strip_tags($video->description ?: $video->title), 150))
@section('og-type', 'video.other')
@section('og-image', $video->thumbnail_url ? url($video->thumbnail_url) : 'https://i.ytimg.com/vi/'.$video->youtube_id.'/hqdefault.jpg')

@push('head')
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'VideoObject',
            'name' => $video->title,
            'description' => \Illuminate\Support\Str::limit(strip_tags($video->description ?: $video->title), 200),
            'thumbnailUrl' => $video->thumbnail_url ? url($video->thumbnail_url) : 'https://i.ytimg.com/vi/'.$video->youtube_id.'/hqdefault.jpg',
            'uploadDate' => $video->published_at?->toIso8601String(),
            'url' => route('public.watch', $video->youtube_id),
            'embedUrl' => 'https://www.youtube.com/embed/'.$video->youtube_id,
            'interactionStatistic' => [
                '@type' => 'InteractionCounter',
                'interactionType' => 'https://schema.org/WatchAction',
                'userInteractionCount' => $video->view_count,
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
@endpush

@section('content')
    <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 grid gap-10 py-8 lg:grid-cols-[1fr_360px] lg:py-10">
        <div class="min-w-0 space-y-6">
            <div class="relative aspect-video overflow-hidden rounded-xl bg-black shadow-xl">
                <iframe class="absolute inset-0 size-full" src="https://www.youtube.com/embed/{{ $video->youtube_id }}" title="{{ $video->title }}" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
            </div>

            <div class="space-y-3">
                @if ($video->theme)
                    <a class="cursor-pointer font-mono text-[11px] font-semibold tracking-[0.2em] uppercase hover:underline" style="color: {{ $video->theme->color }}" href="{{ route('public.themes.show', $video->theme) }}">{{ $video->theme->name }}</a>
                @endif
                <h1 class="font-display text-3xl tracking-wide break-words uppercase sm:text-4xl">{{ $video->title }}</h1>
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <p class="text-sm text-muted-foreground">{{ \App\Support\Format::views($video->view_count) }} views · {{ $video->published_at?->format('M j, Y') }}</p>
                    <div class="flex gap-2">
                        <button class="group/button inline-flex shrink-0 items-center justify-center border border-transparent bg-clip-padding text-sm font-medium whitespace-nowrap transition-all outline-none select-none focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50 active:not-aria-[haspopup]:translate-y-px disabled:pointer-events-none disabled:opacity-50 bg-secondary text-secondary-foreground hover:bg-[color-mix(in_oklch,var(--secondary),var(--foreground)_5%)] h-8 gap-1 rounded-[min(var(--radius-md),10px)] px-2.5 cursor-pointer" data-share="{{ route('public.watch', $video->youtube_id) }}" type="button">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-share-2" aria-hidden="true"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" x2="15.42" y1="13.51" y2="17.49"/><line x1="15.41" x2="8.59" y1="6.51" y2="10.49"/></svg>
                            Share
                        </button>
                        <a class="group/button inline-flex shrink-0 items-center justify-center border border-transparent bg-clip-padding text-sm font-medium whitespace-nowrap transition-all outline-none select-none focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50 active:not-aria-[haspopup]:translate-y-px disabled:pointer-events-none disabled:opacity-50 bg-secondary text-secondary-foreground hover:bg-[color-mix(in_oklch,var(--secondary),var(--foreground)_5%)] h-8 gap-1 rounded-[min(var(--radius-md),10px)] px-2.5 cursor-pointer" href="https://www.youtube.com/watch?v={{ $video->youtube_id }}" rel="noreferrer" target="_blank">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-external-link" aria-hidden="true"><path d="M15 3h6v6"/><path d="M10 14 21 3"/><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/></svg>
                            YouTube
                        </a>
                    </div>
                </div>
            </div>

            @if ($video->theme)
                <div class="flex items-start gap-4 rounded-xl border bg-card p-5">
                    <img alt="" class="size-12 shrink-0 rounded-full" src="/ext/yt3.googleusercontent.com/Y2tze3kq7JK-GnTurfibM3izpg34B_OY0T30QjLzJPRMmsCVPnZaqdo6stUN8-xOU10P8CAp=s160-c-k-c0x00ffffff-no-rj"/>
                    <div class="min-w-0 space-y-1">
                        <p class="font-semibold">{{ $video->theme->kicker ?: $video->theme->name }}</p>
                        <p class="text-sm text-muted-foreground">{{ $video->theme->description }}</p>
                        <a class="inline-block cursor-pointer pt-1 text-sm font-medium text-primary hover:underline" href="{{ route('public.themes.show', $video->theme) }}">All {{ $video->theme->videos()->active()->count() }} episodes</a>
                    </div>
                </div>
            @endif

            @if ($video->description)
                <div class="rounded-xl border bg-card p-5">
                    <p class="text-sm whitespace-pre-line text-muted-foreground">{{ $video->description }}</p>
                </div>
            @endif
        </div>

        <aside class="space-y-4">
            <h2 class="font-display text-2xl tracking-wide uppercase">Up next</h2>
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-1">
                @foreach ($related as $item)
                    @include('public.partials.video-card', ['video' => $item, 'showTheme' => true])
                @endforeach
            </div>
        </aside>
    </div>

    <script>
        document.querySelectorAll("[data-share]").forEach(function (button) {
            button.addEventListener("click", function () {
                var url = location.origin + button.dataset.share;
                if (navigator.share) { navigator.share({ url: url, title: document.title }).catch(function () {}); }
                else { navigator.clipboard && navigator.clipboard.writeText(url); }
            });
        });
    </script>
@endsection
