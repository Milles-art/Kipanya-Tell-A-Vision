<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin sign in · Kipanya</title>
    <meta name="robots" content="noindex">
    <link rel="icon" href="/favicon.ico">
    <link rel="stylesheet" href="/_hercules/font/css2?family=Anton&amp;family=Outfit:wght@300..800&amp;display=swap">
    <style>
        :root { --red:#ef3a42; --bg:#0c0f0c; --card:#151a15; --ink:#f5f3ea; --muted:#a7ad9f; --line:#283028; --accent:#f2b632; }
        * { box-sizing: border-box; }
        body { margin:0; background: radial-gradient(circle at 18% 8%, rgba(239,58,66,.14), transparent 42%), radial-gradient(circle at 85% 92%, rgba(242,182,50,.10), transparent 40%), var(--bg); color:var(--ink); font-family:"Outfit",ui-sans-serif,system-ui,-apple-system,"Segoe UI",sans-serif; font-size:15px; }
        .wrap { min-height:100vh; display:grid; place-items:center; padding:22px; }
        .card { width:100%; max-width:390px; background:var(--card); border:1px solid var(--line); border-radius:16px; padding:26px; box-shadow:0 24px 60px rgba(0,0,0,.45); }
        .brand { display:flex; align-items:center; gap:10px; justify-content:center; margin-bottom:20px; }
        .mark { width:36px; height:36px; border-radius:10px; background:var(--red); color:#fff; display:grid; place-items:center; box-shadow:0 0 0 3px rgba(239,58,66,.28); }
        .name { font-weight:700; line-height:1.1; font-size:15px; }
        .sub { font-size:9px; letter-spacing:.2em; text-transform:uppercase; color:var(--muted); }
        h1 { font-family:"Anton",Impact,sans-serif; font-weight:700; letter-spacing:-.02em; font-size:28px; margin:0; text-align:center; }
        .hint { text-align:center; color:var(--muted); font-size:13px; margin:6px 0 20px; }
        label { display:grid; gap:5px; font-size:10px; font-weight:600; text-transform:uppercase; letter-spacing:.1em; color:var(--muted); margin-bottom:12px; }
        input { width:100%; border:1px solid var(--line); border-radius:8px; padding:9px 11px; font:inherit; font-size:14px; background:#1d231d; color:var(--ink); }
        input:focus { outline:2px solid rgba(239,58,66,.45); outline-offset:1px; }
        .check { display:flex; align-items:center; gap:7px; text-transform:none; letter-spacing:normal; font-size:13px; font-weight:500; color:var(--ink); }
        .check input { width:auto; }
        button { width:100%; margin-top:6px; border:1px solid transparent; border-radius:6px; background:var(--red); color:#fff; padding:9px 14px; font:inherit; font-size:14px; font-weight:500; cursor:pointer; }
        button:hover { background:#d92f37; }
        .error { color:var(--red); font-size:12px; margin-top:8px; }
        .foot { text-align:center; font-size:12px; color:var(--muted); margin-top:16px; }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="card">
            <div class="brand">
                <div class="mark">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m17 2-5 5-5-5"/><rect width="20" height="15" x="2" y="7" rx="2"/></svg>
                </div>
                <div>
                    <div class="name">Kipanya</div>
                    <div class="sub">Control room</div>
                </div>
            </div>
            <h1>Admin sign in</h1>
            <p class="hint">Sign in to manage videos on Kipanya Tell A Vision.</p>
            <form method="POST" action="{{ route('admin.login.store') }}">
                @csrf
                <label>
                    Email
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
                </label>
                <label>
                    Password
                    <input type="password" name="password" required autocomplete="current-password">
                </label>
                <label class="check">
                    <input type="checkbox" name="remember" value="1"> Remember me
                </label>
                @if ($errors->any())
                    <div class="error">{{ $errors->first() }}</div>
                @endif
                <button type="submit">Sign in</button>
            </form>
            <p class="foot">Local admin · Laravel backend</p>
        </div>
    </div>
</body>
</html>
