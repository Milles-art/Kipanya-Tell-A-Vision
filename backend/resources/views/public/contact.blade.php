@extends('public.layout')

@section('title', 'Contact | Kipanya Tell A Vision')
@section('description', 'Partnerships, story ideas or KP Wear. Reach the Kipanya Tell A Vision team.')

@section('content')
    <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 space-y-12 py-16">
        <div class="max-w-2xl space-y-4">
            <p class="font-mono text-[11px] font-semibold tracking-[0.2em] text-primary uppercase">Wasiliana nasi</p>
            <h1 class="font-display text-5xl tracking-wide uppercase sm:text-6xl">Let's work together</h1>
            <p class="text-lg text-muted-foreground">Partnerships, story ideas or KP Wear. Reach the team and we'll get back to you.</p>
        </div>

        <div class="grid gap-5 md:grid-cols-3">
            <div class="space-y-3 rounded-2xl border bg-card p-6">
                <span class="grid size-11 place-items-center rounded-lg bg-accent text-accent-foreground">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-handshake size-5" aria-hidden="true"><path d="m11 17 2 2a1 1 0 1 0 3-3"/><path d="m14 14 2.5 2.5a1 1 0 1 0 3-3l-3.88-3.88a3 3 0 0 0-4.24 0l-.88.88a1 1 0 1 1-3-3l2.81-2.81a5.79 5.79 0 0 1 7.06-.87l.47.28a2 2 0 0 0 1.42.25L21 4"/><path d="m21 3 1 11h-2"/><path d="M3 3 2 14l6.5 6.5a1 1 0 1 0 3-3"/><path d="M3 4h8"/></svg>
                </span>
                <h2 class="font-display text-3xl tracking-wide uppercase">Partnerships</h2>
                <p class="text-muted-foreground">Documentary series, sponsored segments and community projects like Watafutaji.</p>
            </div>
            <div class="space-y-3 rounded-2xl border bg-card p-6">
                <span class="grid size-11 place-items-center rounded-lg bg-accent text-accent-foreground">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-lightbulb size-5" aria-hidden="true"><path d="M15 14c.2-1 .7-1.7 1.5-2.5 1-.9 1.5-2.2 1.5-3.5A6 6 0 0 0 6 8c0 1 .2 2.2 1.5 3.5.7.7 1.3 1.5 1.5 2.5"/><path d="M9 18h6"/><path d="M10 22h4"/></svg>
                </span>
                <h2 class="font-display text-3xl tracking-wide uppercase">Story ideas</h2>
                <p class="text-muted-foreground">Know a kikundi, a builder or a question Kalamu should tackle? Tell us.</p>
            </div>
            <div class="space-y-3 rounded-2xl border bg-card p-6">
                <span class="grid size-11 place-items-center rounded-lg bg-accent text-accent-foreground">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-shirt size-5" aria-hidden="true"><path d="M20.38 3.46 16 2a4 4 0 0 1-8 0L3.62 3.46a2 2 0 0 0-1.34 2.23l.58 3.47a1 1 0 0 0 .99.84H6v10c0 1.1.9 2 2 2h8a2 2 0 0 0 2-2V10h2.15a1 1 0 0 0 .99-.84l.58-3.47a2 2 0 0 0-1.34-2.23z"/></svg>
                </span>
                <h2 class="font-display text-3xl tracking-wide uppercase">KP Wear</h2>
                <p class="text-muted-foreground">Tees, stickers and merch. The shop opens to the community first.</p>
            </div>
        </div>

        @push('head')
            <style>
                .contact-form label { display: block; font-size: .8rem; font-weight: 600; }
                .contact-form :is(input, select, textarea) { margin-top: .35rem; width: 100%; border-radius: .5rem; border: 1px solid var(--input); background: var(--background); padding: .55rem .75rem; font-size: .875rem; color: var(--foreground); font-family: inherit; }
                .contact-form :is(input, select, textarea):focus { outline: none; border-color: var(--ring); box-shadow: 0 0 0 3px color-mix(in oklch, var(--ring), transparent 75%); }
                .contact-form .field-error { display: block; margin-top: .25rem; font-size: .75rem; color: var(--destructive); }
                .contact-form .hp { position: absolute; left: -9999px; width: 1px; height: 1px; overflow: hidden; }
                .contact-form .notice { border-radius: .5rem; border: 1px solid; padding: .6rem .9rem; font-size: .85rem; }
                .contact-form .notice-ok { border-color: var(--primary); background: color-mix(in oklch, var(--primary), transparent 90%); }
                .contact-form .notice-error { border-color: var(--destructive); background: color-mix(in oklch, var(--destructive), transparent 90%); }
            </style>
        @endpush

        <form method="POST" action="{{ route('public.contact.store') }}" class="contact-form space-y-4 rounded-2xl border bg-card p-6">
            @csrf
            <div class="space-y-1">
                <p class="font-mono text-[11px] font-semibold tracking-[0.2em] text-primary uppercase">Tuma ujumbe</p>
                <h2 class="font-display text-3xl tracking-wide uppercase">Send a message</h2>
            </div>

            @if (session('status'))
                <p class="notice notice-ok">{{ session('status') }}</p>
            @endif
            @if (session('error'))
                <p class="notice notice-error">{{ session('error') }}</p>
            @endif

            <div class="grid gap-4 sm:grid-cols-2">
                <label>Name
                    <input name="name" type="text" value="{{ old('name') }}" required maxlength="100" autocomplete="name">
                    @error('name') <span class="field-error">{{ $message }}</span> @enderror
                </label>
                <label>Email
                    <input name="email" type="email" value="{{ old('email') }}" required maxlength="150" autocomplete="email">
                    @error('email') <span class="field-error">{{ $message }}</span> @enderror
                </label>
            </div>

            <label>What is it about?
                <select name="topic" required>
                    @foreach ($topics as $topic)
                        <option value="{{ $topic }}" @selected(old('topic') === $topic)>{{ $topic }}</option>
                    @endforeach
                </select>
                @error('topic') <span class="field-error">{{ $message }}</span> @enderror
            </label>

            <label>Message
                <textarea name="message" rows="5" required maxlength="5000" placeholder="Tell us what you have in mind...">{{ old('message') }}</textarea>
                @error('message') <span class="field-error">{{ $message }}</span> @enderror
            </label>

            <div class="hp" aria-hidden="true">
                <label>Website <input name="website" type="text" tabindex="-1" autocomplete="off"></label>
            </div>

            <button type="submit" class="inline-flex h-10 cursor-pointer items-center justify-center rounded-md bg-primary px-6 text-sm font-medium text-primary-foreground transition hover:bg-primary/80">Send message</button>
        </form>

        <div class="flex flex-col items-start gap-4 rounded-2xl bg-sidebar p-8 text-sidebar-foreground sm:flex-row sm:items-center sm:justify-between">
            <div class="space-y-1">
                <p class="font-display text-3xl tracking-wide uppercase">Find us on YouTube</p>
                <p class="text-sm text-sidebar-foreground/75">youtube.com/@kipanyatellavision2</p>
            </div>
            <a class="inline-flex h-10 items-center justify-center gap-1.5 rounded-md bg-sidebar-primary px-4 text-sm font-medium text-primary-foreground transition hover:bg-primary/80" href="https://www.youtube.com/@kipanyatellavision2" rel="noreferrer" target="_blank">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-circle-play" aria-hidden="true"><path d="M9 9.003a1 1 0 0 1 1.517-.859l4.997 2.997a1 1 0 0 1 0 1.718l-4.997 2.997A1 1 0 0 1 9 14.996z"/><circle cx="12" cy="12" r="10"/></svg>
                Open the channel
            </a>
        </div>
    </div>
@endsection
