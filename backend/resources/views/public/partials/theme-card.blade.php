@php
    /** @var \App\Models\Content\VideoTheme $theme */
    $color = $theme->color ?: '#e3ae28';
    $covers = $theme->videos->take(4);
    $number = str_pad((string) ($number ?? 1), 2, '0', STR_PAD_LEFT);
@endphp
<a class="group flex cursor-pointer flex-col overflow-hidden rounded-2xl border bg-card transition hover:-translate-y-1 hover:shadow-xl" href="{{ route('public.themes.show', $theme) }}">
    <div class="relative grid aspect-[16/9] grid-cols-2 grid-rows-2 gap-0.5 bg-muted">
        @foreach ($covers as $cover)
            <img alt="" class="size-full object-cover" loading="lazy" src="{{ $cover->thumbnail_url ?: 'https://i.ytimg.com/vi/'.$cover->youtube_id.'/hqdefault.jpg' }}"/>
        @endforeach
        @for ($i = $covers->count(); $i < 4; $i++)
            <div style="background: color-mix(in oklch, {{ $color }}, transparent 82%)"></div>
        @endfor
        <span class="absolute inset-x-0 top-0 h-1.5" style="background: {{ $color }}"></span>
        <span class="absolute bottom-3 left-3 rounded-md bg-black/75 px-2 py-1 font-display text-2xl leading-none text-white">{{ $number }}</span>
    </div>
    <div class="flex flex-1 flex-col gap-2 p-5">
        <p class="font-mono text-[11px] font-semibold tracking-[0.2em] uppercase" style="color: {{ $color }}">{{ $theme->kicker ?: $theme->name }}</p>
        <h2 class="font-display text-3xl tracking-wide uppercase">{{ $theme->name }}</h2>
        <p class="line-clamp-3 flex-1 text-sm text-muted-foreground">{{ $theme->description }}</p>
        <p class="flex items-center justify-between pt-2 text-sm font-medium">
            {{ $theme->videos_count }} episodes
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right size-4 transition group-hover:translate-x-1" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
        </p>
    </div>
</a>
