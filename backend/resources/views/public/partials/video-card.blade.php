@php
    /** @var \App\Models\Content\Video $video */
    $showTheme = $showTheme ?? false;
@endphp
<div class="group min-w-0 space-y-3">
    <a class="relative block aspect-video cursor-pointer overflow-hidden rounded-lg bg-muted" href="{{ route('public.watch', $video->youtube_id) }}">
        <img src="{{ $video->thumbnail_url ?: 'https://i.ytimg.com/vi/'.$video->youtube_id.'/hqdefault.jpg' }}" alt="{{ $video->title }}" loading="lazy" class="size-full object-cover transition-transform duration-500 group-hover:scale-105"/>
        <span class="absolute inset-0 grid place-items-center bg-black/0 transition group-hover:bg-black/25">
            <span class="grid size-12 scale-75 place-items-center rounded-full bg-primary text-primary-foreground opacity-0 shadow-lg transition group-hover:scale-100 group-hover:opacity-100">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-play size-5 fill-current" aria-hidden="true"><path d="M5 5a2 2 0 0 1 3.008-1.728l11.997 6.998a2 2 0 0 1 .003 3.458l-12 7A2 2 0 0 1 5 19z"></path></svg>
            </span>
        </span>
        <span class="absolute right-2 bottom-2 grid size-6 place-items-center rounded bg-primary text-primary-foreground shadow-sm" title="Video">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-play size-3 fill-current" aria-hidden="true"><path d="M5 5a2 2 0 0 1 3.008-1.728l11.997 6.998a2 2 0 0 1 .003 3.458l-12 7A2 2 0 0 1 5 19z"></path></svg>
        </span>
    </a>
    <div class="space-y-1">
        @if ($showTheme && $video->theme)
            <a class="cursor-pointer font-mono text-[11px] font-semibold tracking-[0.15em] uppercase hover:underline" style="color: {{ $video->theme->color }}" href="{{ route('public.themes.show', $video->theme) }}">{{ $video->theme->name }}</a>
        @endif
        <a class="line-clamp-2 cursor-pointer font-semibold leading-snug break-words hover:text-primary" href="{{ route('public.watch', $video->youtube_id) }}">{{ $video->title }}</a>
        <p class="text-xs text-muted-foreground">{{ \App\Support\Format::views($video->view_count) }} views · {{ $video->published_at?->format('M j, Y') }}</p>
    </div>
</div>
