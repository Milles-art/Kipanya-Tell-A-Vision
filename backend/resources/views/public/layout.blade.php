<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Kipanya Tell A Vision')</title>
    <meta name="description" content="@yield('description', 'Every episode from Kipanya Tell A Vision, sorted by theme and played right here.')">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:site_name" content="Kipanya Tell A Vision">
    <meta property="og:type" content="@yield('og-type', 'website')">
    <meta property="og:title" content="@yield('title', 'Kipanya Tell A Vision')">
    <meta property="og:description" content="@yield('description', 'Every episode from Kipanya Tell A Vision, sorted by theme and played right here.')">
    <meta property="og:url" content="{{ url()->current() }}">
    @hasSection('og-image')
        <meta property="og:image" content="@yield('og-image')">
    @endif
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', 'Kipanya Tell A Vision')">
    <meta name="twitter:description" content="@yield('description', 'Every episode from Kipanya Tell A Vision, sorted by theme and played right here.')">
    @stack('head')
    <link rel="icon" href="/favicon.ico">
    <link rel="stylesheet" href="/_hercules/font/css2.css">
    <link rel="stylesheet" href="/assets/site.css">
    <script>
        (function () {
            try {
                var t = localStorage.getItem("theme");
                if (t !== "light" && t !== "dark" && t !== "system") { t = "system"; }
                var d = matchMedia("(prefers-color-scheme: dark)").matches;
                var r = t === "system" ? (d ? "dark" : "light") : t;
                var e = document.documentElement;
                e.classList.add(r);
                e.style.colorScheme = r;
            } catch (e) {}
        })();
    </script>
    <style>
        .nav-link { position: relative; }
        .nav-link:hover { background: color-mix(in oklch, var(--foreground), transparent 94%); }
        .nav-link-active { color: var(--foreground); }
        .nav-link-active::after { content: ""; position: absolute; left: .75rem; right: .75rem; bottom: .15rem; height: 2px; border-radius: 9999px; background: var(--primary); }
        [data-site-header] { transition: box-shadow .2s ease; }
        [data-site-header].is-scrolled { box-shadow: 0 10px 30px -20px rgba(0, 0, 0, .5); }
        .mobile-nav { display: none; border-bottom: 1px solid var(--border); background: var(--background); }
        .mobile-nav.open { display: block; }
        .mobile-nav-link:hover { background: color-mix(in oklch, var(--foreground), transparent 94%); }
        .mobile-nav-link-active { background: color-mix(in oklch, var(--primary), transparent 90%); color: var(--foreground); }
    </style>
</head>
<body>
<div class="flex min-h-screen flex-col bg-background">
    @include('public.partials.header')

    <main class="flex-1">
        @yield('content')
    </main>

    @include('public.partials.footer')
</div>
<script>
    (function () {
        var toggle = document.querySelector("[data-theme-toggle]");
        toggle && toggle.addEventListener("click", function () {
            var root = document.documentElement;
            var next = root.classList.contains("dark") ? "light" : "dark";
            root.classList.remove("light", "dark");
            root.classList.add(next);
            root.style.colorScheme = next;
            try { localStorage.setItem("theme", next); } catch (e) {}
        });

        var menu = document.querySelector("[data-mobile-menu]");
        var mobileNav = document.getElementById("mobile-nav");
        function closeMenu() {
            if (!mobileNav) return;
            mobileNav.classList.remove("open");
            menu && menu.setAttribute("aria-expanded", "false");
        }
        if (menu && mobileNav) {
            menu.addEventListener("click", function () {
                var open = mobileNav.classList.toggle("open");
                menu.setAttribute("aria-expanded", open ? "true" : "false");
            });
            mobileNav.querySelectorAll("a").forEach(function (link) {
                link.addEventListener("click", closeMenu);
            });
            document.addEventListener("keydown", function (event) {
                if (event.key === "Escape") closeMenu();
            });
        }

        var header = document.querySelector("[data-site-header]");
        if (header) {
            var onScroll = function () {
                header.classList.toggle("is-scrolled", window.scrollY > 8);
            };
            onScroll();
            window.addEventListener("scroll", onScroll, { passive: true });
        }
    })();
</script>
</body>
</html>
