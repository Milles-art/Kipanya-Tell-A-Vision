<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Admin' }} · Kipanya Content</title>
    <link rel="stylesheet" href="{{ asset('admin.css') }}">
</head>
<body>
<div class="layout">
    <aside class="sidebar">
        <div class="brand">
            <strong>Kipanya.</strong>
            <span>Content Admin</span>
        </div>
        <nav class="nav">
            @php
                $items = [
                    ['admin.dashboard', 'Dashboard'],
                    ['admin.playlists.index', 'Playlists'],
                    ['admin.themes.index', 'Themes'],
                    ['admin.videos.index', 'Videos'],
                    ['admin.sync-log.index', 'Sync log'],
                ];
            @endphp
            @foreach($items as [$routeName, $label])
                @if(Route::has($routeName))
                    <a href="{{ route($routeName) }}" class="{{ request()->routeIs($routeName) || request()->routeIs(str_replace('.index', '.*', $routeName)) ? 'active' : '' }}">
                        <span class="dot"></span>{{ $label }}
                    </a>
                @endif
            @endforeach
        </nav>
        <div class="sidebar-foot">{{ now()->format('D d M Y') }}</div>
    </aside>

    <div class="main">
        <header class="topbar">
            <h1>{{ $heading ?? $title ?? 'Dashboard' }}</h1>
            <div class="who">
                <span class="avatar">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 2)) }}</span>
                <span>{{ auth()->user()->name ?? 'Admin' }}</span>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="btn ghost small">Sign out</button>
                </form>
            </div>
        </header>

        <main class="workspace">
            @if(session('success'))
                <div class="flash success">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="flash error">
                    <strong>Please check the following.</strong>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
