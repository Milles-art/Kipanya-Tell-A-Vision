<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign in · Kipanya Content</title>
    <link rel="stylesheet" href="{{ asset('admin.css') }}">
</head>
<body>
<div class="login-wrap">
    <div class="login-card">
        <h1>Kipanya Content</h1>
        <p class="sub">Sign in to manage the video catalogue, themes and playlists.</p>

        @if($errors->any())
            <div class="flash error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}">
            @csrf
            <div class="field-row">
                <label class="field" for="email">Email</label>
                <input id="email" name="email" type="email" required autofocus value="{{ old('email') }}" autocomplete="username">
            </div>
            <div class="field-row">
                <label class="field" for="password">Password</label>
                <input id="password" name="password" type="password" required autocomplete="current-password">
            </div>
            <label class="check"><input type="checkbox" name="remember" value="1"> Keep me signed in</label>
            <button type="submit" class="btn primary">Sign in</button>
        </form>
    </div>
</div>
</body>
</html>
