<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Content' }} · Kipanya Content</title>
    <link rel="stylesheet" href="{{ asset('admin.css') }}">
</head>
<body>
<header class="topbar">
    <div class="topbar-inner">
        <div class="brand-inline">
            <strong>Kipanya.</strong>
            <span>Content</span>
        </div>
        <div class="who">
            <span>{{ auth()->user()->name ?? 'Admin' }}</span>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="btn ghost small">Sign out</button>
            </form>
        </div>
    </div>
</header>

<main class="workspace">
    @if(session('success'))
        <div class="flash success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="flash error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    @yield('content')
</main>
</body>
</html>
