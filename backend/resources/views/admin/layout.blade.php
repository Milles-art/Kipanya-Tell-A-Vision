<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') · Kipanya Admin</title>
    <meta name="robots" content="noindex">
    <link rel="icon" href="/favicon.ico">
    <link rel="stylesheet" href="/_hercules/font/css2?family=Anton&amp;family=Outfit:wght@300..800&amp;family=JetBrains+Mono:wght@400..700&amp;display=swap">
    <style>
        /* Design tokens mirrored from the deployed Kipanya (Hercules) admin. */
        :root {
            --background: #0c0f0c;
            --foreground: #f5f3ea;
            --card: #151a15;
            --card-foreground: #f5f3ea;
            --popover: #151a15;
            --primary: #ef3a42;
            --primary-foreground: #ffffff;
            --secondary: #1d231d;
            --secondary-foreground: #f5f3ea;
            --muted: #1d231d;
            --muted-foreground: #a7ad9f;
            --accent: #f2b632;
            --accent-foreground: #0c0f0c;
            --border: #283028;
            --input: #283028;
            --ring: #ef3a42;
            --sidebar: #070907;
            --sidebar-foreground: #f5f3ea;
            --sidebar-primary: #ef3a42;
            --sidebar-accent: #151a15;
            --sidebar-border: #283028;
            --destructive: #ff5a61;
            --success: #6fbf8f;
            --radius: 0.5rem;
            --color-kalamu: #f28c28;
            --color-tembo: #6fbf8f;
            --color-watafutaji: #ef3a42;
            --color-kaypee: #5b8def;
            --color-matukio: #b06fef;
            --color-fikra: #f2b632;
        }
        html.light {
            --background: #f6f4ec;
            --foreground: #1d211b;
            --card: #ffffff;
            --card-foreground: #1d211b;
            --popover: #ffffff;
            --secondary: #eceee7;
            --secondary-foreground: #1d211b;
            --muted: #eceee7;
            --muted-foreground: #6b7365;
            --border: #d9ded2;
            --input: #d9ded2;
            --sidebar: #f0efe6;
            --sidebar-foreground: #1d211b;
            --sidebar-accent: #e3e5da;
            --sidebar-border: #d9ded2;
        }
        * { box-sizing: border-box; }
        html, body { margin: 0; padding: 0; }
        body {
            background: var(--background);
            color: var(--foreground);
            font-family: "Outfit", ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif;
            font-size: 15px;
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }
        h1, h2, h3, p { margin: 0; }
        a { color: inherit; text-decoration: none; }
        button { font-family: inherit; }
        .icon { width: 16px; height: 16px; display: inline-block; flex: none; }
        .font-display { font-family: "Anton", Impact, ui-sans-serif, sans-serif; font-weight: 700; letter-spacing: -.02em; }
        .font-mono { font-family: "JetBrains Mono", ui-monospace, SFMono-Regular, Menlo, monospace; }
        .muted { color: var(--muted-foreground); }
        .sr-only { position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0 0 0 0); white-space: nowrap; }

        /* ---------- App shell ---------- */
        .app-shell { display: flex; min-height: 100vh; background: var(--background); }
        .sidebar {
            position: sticky; top: 0; display: none; flex-direction: column; flex: 0 0 16rem;
            width: 16rem; height: 100vh; padding: 1rem; background: var(--sidebar);
            color: var(--sidebar-foreground); border-right: 1px solid var(--sidebar-border);
        }
        @media (min-width: 768px) { .sidebar { display: flex; } }
        .side-brand { display: flex; align-items: center; gap: .625rem; padding: .5rem .5rem; }
        .side-mark {
            position: relative; display: grid; place-items: center; width: 2.25rem; height: 2.25rem;
            border-radius: .5rem; background: var(--primary); color: var(--primary-foreground);
            box-shadow: 0 0 0 3px color-mix(in oklch, var(--primary), transparent 75%);
        }
        .side-mark .icon { width: 1.25rem; height: 1.25rem; }
        .mark-dot {
            position: absolute; top: -.125rem; right: -.125rem; width: .625rem; height: .625rem;
            border-radius: 999px; border: 2px solid var(--sidebar); background: #f0472b;
        }
        .side-brand-name { font-size: 15px; font-weight: 700; letter-spacing: -.02em; line-height: 1.1; }
        .side-brand-sub {
            font-family: "JetBrains Mono", monospace; font-size: 10px; letter-spacing: .18em;
            text-transform: uppercase; opacity: .6; line-height: 1.1;
        }
        .side-nav { display: flex; flex-direction: column; gap: .25rem; margin-top: 2rem; }
        .side-nav-bottom { margin-top: 1rem; padding-top: 1rem; border-top: 1px solid var(--sidebar-border); }
        .side-link {
            display: flex; align-items: center; gap: .75rem; width: 100%; padding: .5rem .75rem;
            border: 0; border-radius: .5rem; background: transparent; color: color-mix(in oklch, var(--sidebar-foreground), transparent 30%);
            font-size: 14px; font-weight: 500; text-align: left; cursor: pointer; transition: background .15s, color .15s;
        }
        .side-link .icon { width: 1.1rem; height: 1.1rem; }
        .side-link:hover, .side-link.active { background: var(--sidebar-accent); color: var(--sidebar-foreground); }
        .side-foot { margin-top: auto; padding-top: 1rem; border-top: 1px solid var(--sidebar-border); display: grid; gap: .5rem; }
        .side-foot .side-link { font-size: 13px; font-weight: 400; }
        .built-with {
            font-family: "JetBrains Mono", monospace; font-size: 9px; letter-spacing: .16em;
            text-transform: uppercase; color: var(--muted-foreground); padding: .25rem .75rem;
        }

        .main { flex: 1; min-width: 0; padding: 1.5rem 1rem 6rem; }
        @media (min-width: 640px) { .main { padding-left: 1.5rem; padding-right: 1.5rem; } }
        @media (min-width: 768px) { .main { padding: 2.5rem 2.5rem 3rem; } }
        .container { width: 100%; max-width: 72rem; margin: 0 auto; }
        .stack { display: flex; flex-direction: column; }
        .stack-8 { gap: 2rem; }
        .stack-6 { gap: 1.5rem; }

        /* ---------- Page header ---------- */
        .page-head { display: flex; flex-direction: column; gap: 1rem; }
        @media (min-width: 640px) { .page-head { flex-direction: row; align-items: flex-start; justify-content: space-between; } }
        .page-head-text { display: grid; gap: .25rem; }
        .page-title { font-size: 24px; font-weight: 600; letter-spacing: -.02em; line-height: 1.2; }
        .page-title .font-display { font-size: 30px; font-weight: 700; }
        .page-sub { color: var(--muted-foreground); font-size: 14px; }
        .head-actions { display: flex; flex: none; align-items: center; gap: .5rem; flex-wrap: wrap; }

        /* ---------- Buttons ---------- */
        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: .375rem;
            height: 36px; padding: 0 .75rem; border: 1px solid transparent; border-radius: 6px;
            background: var(--secondary); color: var(--secondary-foreground); font-size: 14px;
            font-weight: 500; white-space: nowrap; cursor: pointer; transition: background .15s, border-color .15s;
        }
        .btn:hover { background: color-mix(in oklch, var(--secondary), var(--foreground) 6%); }
        .btn .icon { width: 1rem; height: 1rem; }
        .btn-primary { background: var(--primary); color: var(--primary-foreground); }
        .btn-primary:hover { background: color-mix(in oklch, var(--primary), #000 12%); }
        .btn-ghost { background: transparent; color: var(--muted-foreground); }
        .btn-ghost:hover { background: var(--muted); color: var(--foreground); }
        .btn-danger { color: var(--destructive); border-color: color-mix(in oklch, var(--destructive), transparent 65%); background: transparent; }
        .btn-danger:hover { background: color-mix(in oklch, var(--destructive), transparent 88%); }
        .btn-sm { height: 32px; padding: 0 .625rem; font-size: 13px; }
        .btn-icon {
            display: inline-grid; place-items: center; width: 36px; height: 36px; padding: 0;
            border: 1px solid var(--border); border-radius: 8px; background: var(--card);
            color: var(--muted-foreground); cursor: pointer; transition: background .15s, color .15s, border-color .15s;
        }
        .btn-icon:hover { color: var(--foreground); border-color: var(--primary); background: var(--secondary); }
        .btn-icon.is-on { color: var(--accent); border-color: color-mix(in oklch, var(--accent), transparent 55%); }
        .btn-icon .icon { width: 1.05rem; height: 1.05rem; }

        /* ---------- Cards ---------- */
        .card { background: var(--card); border: 1px solid var(--border); border-radius: 1rem; padding: 1.25rem; }
        .section { display: grid; gap: .75rem; }
        .section-head { display: flex; align-items: center; justify-content: space-between; gap: 1rem; }
        .section-title { font-size: 18px; font-weight: 600; }

        /* Sync card with the live blur orb + scanline overlay. */
        .sync-card {
            position: relative; overflow: hidden; border-radius: 1rem; background: var(--sidebar);
            padding: 1.5rem; color: var(--sidebar-foreground);
        }
        .sync-card::before {
            content: ""; position: absolute; top: -5rem; right: -4rem; width: 16rem; height: 16rem;
            border-radius: 999px; background: color-mix(in oklch, var(--sidebar-primary), transparent 75%); filter: blur(60px);
        }
        .sync-card::after {
            content: ""; position: absolute; inset: 0; pointer-events: none;
            background: repeating-linear-gradient(0deg, transparent 0 3px, color-mix(in oklch, var(--sidebar-foreground), transparent 96%) 3px 4px);
        }
        .sync-inner {
            position: relative; z-index: 1; display: flex; flex-direction: column; gap: 1.25rem;
        }
        @media (min-width: 640px) { .sync-inner { flex-direction: row; align-items: center; justify-content: space-between; } }
        .sync-eyebrow {
            display: flex; align-items: center; gap: .5rem; font-family: "JetBrains Mono", monospace;
            font-size: 11px; letter-spacing: .2em; text-transform: uppercase;
        }
        .pulse-dot { width: .5rem; height: .5rem; border-radius: 999px; background: #f0472b; animation: pulse 1.6s ease-in-out infinite; }
        @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: .3; } }
        .sync-title { margin-top: .5rem; font-size: 20px; font-weight: 600; }
        .sync-sub { margin-top: .25rem; display: flex; align-items: center; gap: .375rem; font-size: 14px; color: color-mix(in oklch, var(--sidebar-foreground), transparent 30%); }
        .sync-sub .icon { width: 1rem; height: 1rem; }
        .sync-feed {
            display: flex; align-items: center; gap: .75rem; padding: .75rem 1rem; border-radius: .75rem;
            border: 1px solid var(--sidebar-border); background: color-mix(in oklch, var(--sidebar-accent), transparent 40%);
            font-size: 12px; color: color-mix(in oklch, var(--sidebar-foreground), transparent 25%);
        }
        .sync-feed .icon { width: 1.5rem; height: 1.5rem; color: var(--primary); }
        .sync-feed p { line-height: 1.3; }
        .sync-feed .feed-name { font-weight: 600; color: var(--sidebar-foreground); }
        .sync-feed .feed-note { display: flex; align-items: center; gap: .25rem; }
        .sync-feed .feed-note .icon { width: .85rem; height: .85rem; }

        /* Stat cards */
        .stat-grid { display: grid; gap: 1rem; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); }
        .stat-card { background: var(--card); border: 1px solid var(--border); border-radius: 1rem; padding: 1.25rem; }
        .stat-head { display: flex; align-items: center; justify-content: space-between; color: var(--muted-foreground); }
        .stat-label { font-size: 14px; font-weight: 500; }
        .stat-icon { width: 1rem; height: 1rem; }
        .stat-value { margin-top: .75rem; font-size: 36px; font-weight: 700; line-height: 1; font-variant-numeric: tabular-nums; }

        /* Links */
        .link-arrow { display: inline-flex; align-items: center; gap: .375rem; color: var(--muted-foreground); font-size: 14px; font-weight: 500; padding: .375rem .625rem; border-radius: 8px; }
        .link-arrow:hover { background: var(--muted); color: var(--foreground); }
        .link-arrow .icon { width: 1rem; height: 1rem; }

        /* ---------- Video rows ---------- */
        .video-list { display: grid; gap: .5rem; }
        .video-row {
            display: flex; align-items: center; gap: 1rem; padding: .75rem; border: 1px solid var(--border);
            border-radius: .75rem; background: var(--card); transition: border-color .15s;
        }
        .video-row:hover { border-color: color-mix(in oklch, var(--primary), transparent 60%); }
        .thumb-link {
            position: relative; display: block; flex: none; width: 7rem; aspect-ratio: 16 / 9;
            overflow: hidden; border-radius: .5rem; background: var(--muted); cursor: pointer;
        }
        @media (min-width: 640px) { .thumb-link { width: 10rem; } }
        .thumb-link img { width: 100%; height: 100%; object-fit: cover; transition: transform .3s; }
        .video-row:hover .thumb-link img { transform: scale(1.05); }
        .thumb-overlay {
            position: absolute; inset: 0; display: grid; place-items: center; background: rgba(0,0,0,0);
            opacity: 0; transition: background .2s, opacity .2s; color: #fff;
        }
        .video-row:hover .thumb-overlay { background: rgba(0,0,0,.3); opacity: 1; }
        .thumb-overlay .icon { width: 1.75rem; height: 1.75rem; }
        .video-info { flex: 1; min-width: 0; display: grid; gap: .375rem; }
        .video-title {
            font-size: 14px; font-weight: 600; line-height: 1.35; overflow: hidden;
            display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow-wrap: anywhere;
        }
        @media (min-width: 640px) { .video-title { font-size: 16px; } }
        .video-meta { display: flex; flex-wrap: wrap; align-items: center; gap: .375rem; font-size: 12px; color: var(--muted-foreground); }
        .badge {
            display: inline-flex; align-items: center; justify-content: center; gap: .25rem; height: 20px;
            padding: 0 .5rem; border-radius: 999px; border: 1px solid transparent; background: var(--secondary);
            color: var(--muted-foreground); font-size: 12px; font-weight: 500; white-space: nowrap;
        }
        .badge-short { border-color: var(--border); background: var(--muted); }
        .badge-featured { color: var(--accent); border-color: color-mix(in oklch, var(--accent), transparent 60%); background: color-mix(in oklch, var(--accent), transparent 88%); }
        .badge-hidden { color: var(--destructive); border-color: color-mix(in oklch, var(--destructive), transparent 60%); background: color-mix(in oklch, var(--destructive), transparent 88%); }
        .row-actions { display: flex; flex: none; align-items: center; gap: .375rem; }

        /* Dropdown menu (opens on hover or focus) */
        .menu-wrap { position: relative; }
        .dropdown-menu {
            display: none; position: absolute; right: 0; top: calc(100% + .375rem); z-index: 30;
            min-width: 180px; padding: .375rem; border: 1px solid var(--border); border-radius: .625rem;
            background: var(--popover); box-shadow: 0 12px 32px rgba(0,0,0,.45);
        }
        .menu-wrap:hover .dropdown-menu, .menu-wrap:focus-within .dropdown-menu { display: block; }
        .menu-item {
            display: flex; align-items: center; gap: .5rem; width: 100%; padding: .5rem .625rem;
            border: 0; border-radius: .375rem; background: transparent; color: var(--foreground);
            font-size: 13px; text-align: left; cursor: pointer;
        }
        .menu-item:hover { background: var(--secondary); }
        .menu-item .icon { width: 1rem; height: 1rem; color: var(--muted-foreground); }
        .menu-item.danger { color: var(--destructive); }
        .menu-item.danger .icon { color: var(--destructive); }
        .menu-separator { height: 1px; margin: .25rem 0; background: var(--border); }

        /* Tabs */
        .tabs { display: inline-flex; gap: .25rem; padding: .25rem; border-radius: .625rem; background: var(--card); border: 1px solid var(--border); }
        .tab { padding: .375rem .75rem; border: 0; border-radius: .5rem; background: transparent; color: var(--muted-foreground); font-size: 13px; font-weight: 500; cursor: pointer; }
        .tab:hover { color: var(--foreground); }
        .tab.active { background: var(--secondary); color: var(--foreground); }

        /* ---------- Theme cards ---------- */
        .theme-grid { display: grid; gap: 1rem; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); }
        .theme-card {
            display: block; overflow: hidden; border-radius: 1rem; border: 1px solid var(--border);
            background: var(--card); transition: transform .15s, border-color .15s, box-shadow .15s;
        }
        .theme-card:hover { transform: translateY(-2px); border-color: color-mix(in oklch, var(--primary), transparent 60%); box-shadow: 0 12px 28px rgba(0,0,0,.35); }
        .collage { position: relative; display: grid; grid-template-columns: repeat(3, 1fr); gap: 2px; aspect-ratio: 16 / 7; background: var(--muted); overflow: hidden; }
        .collage img { width: 100%; height: 100%; object-fit: cover; transition: transform .5s; }
        .theme-card:hover .collage img { transform: scale(1.05); }
        .collage-stripe { position: absolute; inset-inline: 0; top: 0; z-index: 2; height: 4px; }
        .theme-body { padding: 1rem; display: grid; gap: .5rem; }
        .theme-name-row { display: flex; align-items: center; gap: .5rem; }
        .theme-dot { width: .625rem; height: .625rem; border-radius: 999px; flex: none; box-shadow: 0 0 0 3px color-mix(in oklch, currentColor, transparent 82%); }
        .theme-name { font-size: 20px; font-weight: 600; }
        .theme-desc { font-size: 13px; color: var(--muted-foreground); line-height: 1.45; min-height: 2.9em; }
        .theme-count { display: flex; align-items: center; gap: .375rem; font-size: 13px; font-weight: 600; }
        .theme-count .icon { width: 1rem; height: 1rem; color: var(--muted-foreground); }
        .theme-video-grid { display: grid; gap: 1rem; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); }
        .theme-video-card { overflow: hidden; border-radius: .75rem; border: 1px solid var(--border); background: var(--card); transition: border-color .15s; }
        .theme-video-card:hover { border-color: color-mix(in oklch, var(--primary), transparent 60%); }

        /* ---------- Dialogs ---------- */
        dialog { padding: 0; border: 0; background: transparent; max-width: 100%; }
        dialog::backdrop { background: rgba(0,0,0,.7); backdrop-filter: blur(3px); }
        .dialog {
            width: min(92vw, 30rem); border-radius: 1rem; border: 1px solid var(--border);
            background: var(--card); color: var(--foreground); padding: 1.5rem; box-shadow: 0 24px 64px rgba(0,0,0,.55);
        }
        .dialog.wide { width: min(92vw, 36rem); }
        .dialog-head { display: grid; gap: .5rem; margin-bottom: 1.25rem; }
        .dialog-title { font-size: 18px; font-weight: 600; }
        .dialog-desc { font-size: 14px; color: var(--muted-foreground); }
        .dialog-body { display: grid; gap: 1rem; }
        .dialog-foot { display: flex; justify-content: flex-end; gap: .5rem; margin-top: 1.5rem; }
        .field { display: grid; gap: .375rem; font-size: 14px; font-weight: 500; }
        .field input, .field textarea, .field select {
            width: 100%; border: 1px solid var(--input); border-radius: .5rem; background: var(--secondary);
            color: var(--foreground); padding: .5rem .625rem; font: inherit; font-size: 14px; outline: none;
        }
        .field input:focus, .field textarea:focus, .field select:focus { border-color: var(--ring); box-shadow: 0 0 0 3px color-mix(in oklch, var(--ring), transparent 80%); }
        .choice-list { display: grid; gap: .25rem; max-height: 16rem; overflow: auto; }
        .choice {
            display: flex; align-items: center; gap: .625rem; padding: .5rem .625rem; border-radius: .5rem;
            font-size: 14px; cursor: pointer;
        }
        .choice:hover { background: var(--secondary); }
        .choice input { accent-color: var(--primary); }
        .choice .count { margin-left: auto; color: var(--muted-foreground); font-size: 12px; }

        /* ---------- Tables / pagination / flash ---------- */
        .table { width: 100%; border-collapse: collapse; font-size: 14px; }
        .table th { text-align: left; padding: .5rem .625rem; border-bottom: 1px solid var(--border); color: var(--muted-foreground); font-size: 11px; letter-spacing: .12em; text-transform: uppercase; font-family: "JetBrains Mono", monospace; }
        .table td { padding: .625rem; border-bottom: 1px solid color-mix(in oklch, var(--border), transparent 50%); vertical-align: top; }
        .table tr:last-child td { border-bottom: 0; }
        .pager { display: flex; align-items: center; justify-content: space-between; gap: 1rem; margin-top: 1rem; font-size: 13px; color: var(--muted-foreground); flex-wrap: wrap; }
        .pager-links { display: flex; gap: .5rem; }
        .flash { border-radius: .625rem; padding: .625rem .875rem; margin-bottom: 1rem; font-size: 14px; background: color-mix(in oklch, var(--success), transparent 88%); border: 1px solid color-mix(in oklch, var(--success), transparent 65%); color: var(--success); }
        .flash.error { background: color-mix(in oklch, var(--destructive), transparent 88%); border-color: color-mix(in oklch, var(--destructive), transparent 65%); color: var(--destructive); }
        .empty { text-align: center; color: var(--muted-foreground); padding: 2rem 1rem; font-size: 14px; }
    </style>
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <div class="side-brand">
            <div class="side-mark">
                {!! \App\Support\Icon::tv() !!}
                <span class="mark-dot"></span>
            </div>
            <div>
                <p class="side-brand-name font-display">Kipanya</p>
                <p class="side-brand-sub">Control room</p>
            </div>
        </div>

        <nav class="side-nav">
            <a href="{{ route('admin.dashboard') }}" class="side-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">{!! \App\Support\Icon::dashboard() !!} Dashboard</a>
            <a href="{{ route('admin.videos.index') }}" class="side-link {{ request()->routeIs('admin.videos.*') ? 'active' : '' }}">{!! \App\Support\Icon::film() !!} Videos</a>
            <a href="{{ route('admin.themes.index') }}" class="side-link {{ request()->routeIs('admin.themes.*') ? 'active' : '' }}">{!! \App\Support\Icon::shapes() !!} Themes</a>
        </nav>

        <nav class="side-nav side-nav-bottom">
            <a href="/" class="side-link">{!! \App\Support\Icon::globe() !!} View visitor site</a>
            <a href="https://www.youtube.com/@kipanyatellavision2" target="_blank" rel="noreferrer" class="side-link">{!! \App\Support\Icon::external() !!} Open YouTube channel</a>
        </nav>

        <div class="side-foot">
            <button type="button" class="side-link" id="theme-toggle">{!! \App\Support\Icon::sun() !!} <span>Appearance</span></button>
            <div class="side-link muted" style="cursor:default;">Signed in as {{ auth()->user()->name }}</div>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="side-link">{!! \App\Support\Icon::logout() !!} Sign Out</button>
            </form>
            <p class="built-with">Built with Hercules</p>
        </div>
    </aside>

    <main class="main">
        <div class="container">
            <div class="stack stack-8">
                <div class="page-head">
                    <div class="page-head-text">
                        <h1 class="page-title"><span class="font-display">@yield('heading', 'Dashboard')</span></h1>
                        @hasSection('sub')
                            <p class="page-sub">@yield('sub')</p>
                        @endif
                    </div>
                    <div class="head-actions">@yield('actions')</div>
                </div>

                @if (session('status'))
                    <div class="flash">{{ session('status') }}</div>
                @endif
                @if ($errors->any())
                    <div class="flash error">{{ $errors->first() }}</div>
                @endif

                @yield('content')
            </div>
        </div>
    </main>
</div>

<script>
    // Native dialogs: open/close without any frontend framework.
    document.addEventListener('click', function (event) {
        var trigger = event.target.closest('[data-open-dialog]');
        if (trigger) {
            var dialog = document.getElementById(trigger.getAttribute('data-open-dialog'));
            if (dialog) { dialog.showModal(); }
        }
        var closer = event.target.closest('[data-close-dialog]');
        if (closer) {
            var parent = closer.closest('dialog');
            if (parent) { parent.close(); }
        }
    });
    document.querySelectorAll('dialog').forEach(function (dialog) {
        dialog.addEventListener('click', function (event) {
            if (event.target === dialog) { dialog.close(); }
        });
    });
    // Light/dark appearance toggle (dark is the default, matching the live admin).
    var toggle = document.getElementById('theme-toggle');
    if (toggle) {
        toggle.addEventListener('click', function () {
            var root = document.documentElement;
            var light = root.classList.toggle('light');
            toggle.setAttribute('aria-pressed', String(light));
        });
    }
</script>
</body>
</html>
