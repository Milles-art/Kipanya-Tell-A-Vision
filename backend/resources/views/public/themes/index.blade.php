@extends('public.layout')

@section('title', 'Themes | Kipanya Tell A Vision')
@section('description', 'Watch Kipanya Tell A Vision by theme: Kalamu, 10%, Watafutaji, KayPee Joint, Matukio & Ugeni and Fikra.')

@section('content')
    <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 space-y-10 py-14">
        <div class="max-w-2xl space-y-3">
            <p class="font-mono text-[11px] font-semibold tracking-[0.2em] text-primary uppercase">Mada · Series</p>
            <h1 class="font-display text-5xl tracking-wide uppercase sm:text-6xl">Watch by theme</h1>
            <p class="text-lg text-muted-foreground">Not a feed. A channel with chapters. Pick a series and follow it from the first episode.</p>
        </div>
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($themes as $theme)
                @include('public.partials.theme-card', ['theme' => $theme, 'number' => $loop->iteration])
            @endforeach
        </div>
    </div>
@endsection
