@extends('public.layout')

@section('title', 'About | Kipanya Tell A Vision')
@section('description', "Kipanya Tell A Vision is the home of Masoud Kipanya's videos: sharp commentary, community documentaries and behind-the-scenes series, shot in Tanzania and told in Swahili.")

@section('content')
    <section class="border-b">
        <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 grid gap-10 py-16 lg:grid-cols-[1.3fr_1fr] lg:items-center">
            <div class="space-y-5">
                <p class="font-mono text-[11px] font-semibold tracking-[0.2em] text-primary uppercase">Kuhusu sisi</p>
                <h1 class="font-display text-5xl leading-[0.95] tracking-wide text-balance uppercase sm:text-7xl">Stories about everyday Tanzania</h1>
                <p class="max-w-xl text-lg text-muted-foreground">Kipanya Tell A Vision is the home of Masoud Kipanya's videos: sharp commentary, community documentaries and behind-the-scenes series, shot in Tanzania and told in Swahili.</p>
            </div>
            <div class="relative mx-auto grid size-64 place-items-center rounded-full bg-primary/10 sm:size-80">
                <div class="absolute inset-6 rounded-full border-2 border-dashed border-primary/30"></div>
                <img alt="Kipanya Tell A Vision" class="size-40 rounded-full shadow-2xl ring-8 ring-background sm:size-52" src="/ext/yt3.googleusercontent.com/Y2tze3kq7JK-GnTurfibM3izpg34B_OY0T30QjLzJPRMmsCVPnZaqdo6stUN8-xOU10P8CAp=s160-c-k-c0x00ffffff-no-rj"/>
            </div>
        </div>
    </section>

    <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 grid gap-5 py-16 md:grid-cols-3">
        <div class="space-y-3 rounded-2xl border bg-card p-6">
            <span class="grid size-11 place-items-center rounded-lg bg-primary text-primary-foreground">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-feather size-5" aria-hidden="true"><path d="M14.086 18.412A2 2 0 0 1 12.67 19H5v-7.672a2 2 0 0 1 .586-1.414L11.75 3.75a6 6 0 1 1 8.49 8.49z"/><path d="M16 8 2 22"/><path d="M17.488 15H9"/></svg>
            </span>
            <h2 class="font-display text-3xl tracking-wide uppercase">The pen</h2>
            <p class="text-muted-foreground">Kalamu started as a cartoonist's sketchbook. Today it is a weekly look at politics, family and money, told plainly.</p>
        </div>
        <div class="space-y-3 rounded-2xl border bg-card p-6">
            <span class="grid size-11 place-items-center rounded-lg bg-primary text-primary-foreground">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-users size-5" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><path d="M16 3.128a4 4 0 0 1 0 7.744"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><circle cx="9" cy="7" r="4"/></svg>
            </span>
            <h2 class="font-display text-3xl tracking-wide uppercase">The people</h2>
            <p class="text-muted-foreground">From Temeke's vikundi to Dar es Salaam's car builders, the channel follows people building something from nothing.</p>
        </div>
        <div class="space-y-3 rounded-2xl border bg-card p-6">
            <span class="grid size-11 place-items-center rounded-lg bg-primary text-primary-foreground">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-eye size-5" aria-hidden="true"><path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/><circle cx="12" cy="12" r="3"/></svg>
            </span>
            <h2 class="font-display text-3xl tracking-wide uppercase">The vision</h2>
            <p class="text-muted-foreground">Tell A Vision means telling stories that help people see their own country more clearly, and talk about it.</p>
        </div>
    </div>

    <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 pb-16">
        <div class="flex flex-col items-start gap-5 rounded-2xl bg-sidebar p-8 text-sidebar-foreground sm:flex-row sm:items-center sm:justify-between">
            <h2 class="font-display text-4xl tracking-wide uppercase">Want to work with us?</h2>
            <div class="flex flex-wrap gap-3">
                <a class="inline-flex h-10 items-center justify-center rounded-md bg-sidebar-primary px-4 text-sm font-medium text-primary-foreground transition hover:bg-primary/80" href="{{ route('public.contact') }}">Get in touch</a>
                <a class="inline-flex h-10 items-center justify-center gap-1.5 rounded-md px-4 text-sm font-medium text-sidebar-foreground transition hover:bg-sidebar-accent" href="https://www.youtube.com/@kipanyatellavision2?sub_confirmation=1" rel="noreferrer" target="_blank">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-circle-play" aria-hidden="true"><path d="M9 9.003a1 1 0 0 1 1.517-.859l4.997 2.997a1 1 0 0 1 0 1.718l-4.997 2.997A1 1 0 0 1 9 14.996z"/><circle cx="12" cy="12" r="10"/></svg>
                    Subscribe on YouTube
                </a>
            </div>
        </div>
    </div>
@endsection
