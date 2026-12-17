# Kipanya Tell A Vision — local recreation

A self-contained local copy of <https://video-admin-600822.onhercules.app/>.
All routes, layouts, fonts, scripts, thumbnails and styles are served locally;
only YouTube video playback still needs the internet.

## Run

```bash
./start.sh              # site on http://localhost:5180 + admin backend
# or separately:
node server.js         # static site, http://localhost:5180
cd backend && php artisan serve --host=127.0.0.1 --port=8010
```

The static site has no install step, no build step and no dependencies. The
admin backend is the Laravel app in `backend/` (PHP 8.3+, MySQL).

### Local MySQL

The backend now runs on MySQL. A dedicated local instance (so it can coexist
with any system MySQL) is managed by `./local-mysql.sh`:

```bash
./local-mysql.sh    # creates/starts MariaDB on 127.0.0.1:3307 and the kipanya DB/user
cd backend && php artisan migrate
```

`backend/.env` already points at it (`DB_PORT=3307`, database `kipanya`, user
`kipanya`). To browse it in DBeaver, create a MySQL connection with host
`127.0.0.1`, port `3307`, user `kipanya` and the password from `.env`. The data
directory lives in `/tmp/opencode/mysql-data`; if it is wiped on reboot, rerun
`./local-mysql.sh` and `php artisan migrate --seed`.


## Admin

The working admin lives at <http://localhost:5180/admin> (proxied by
`server.js` to the Laravel backend on port 8010) and signs in at
`/admin/login`:

- Email: `admin@kipanya.local`
- Password: `kipanya-admin-2026`

It mirrors the deployed admin's design and features: dashboard stats, latest
uploads, feature/hide toggles, video editing (title, description, theme,
visibility), add-by-YouTube-link, remove video, theme cards with colors,
theme detail with add-videos, YouTube sync and a sync log. Credentials come
from `ADMIN_EMAIL` / `ADMIN_PASSWORD` in `backend/.env` and are created by
`php artisan db:seed --class=AdminUserSeeder`.

The mirrored Hercules admin shell (the deployed one, non-functional offline)
is kept at `/hercules-admin`.

## Backend API

The Laravel backend also exposes a public JSON API (no auth), proxied through
the static server at `http://localhost:5180/api`:

| Endpoint | Purpose |
|---|---|
| `GET /api/videos` | Visible videos; `status=all|visible|featured|hidden`, `theme=<slug>`, `q=`, `include_hidden=1`, `per_page=` |
| `GET /api/videos/{id}` | One video with its theme |
| `POST /api/videos/{id}/views` | Increment the view counter (throttled to 10/min) |
| `GET /api/themes` | Themes with video counts and collage videos |
| `GET /api/themes/{id}` | One theme with all its videos |
| `GET /api/stats` | Catalogue totals, total views and last sync |

YouTube sync runs hourly (`php artisan schedule:work`, or a system cron calling
`schedule:run`). The RSS feed gateway fetches every active playlist in
parallel, keeps admin edits to theme/visibility intact, and records each run in
the sync log.

## What is included

- 54 prerendered routes: `/`, `/themes`, `/trending`, `/about`, `/contact`,
  6 theme pages, 40 watch pages and the mirrored Hercules admin shell
  (`/hercules-admin`, `/hercules-admin/videos`), plus a 404 fallback.
- The complete shipped JS/CSS bundles, favicon and fonts, including
  `_hercules/` assets used by the original build.
- All YouTube thumbnails and channel avatars downloaded locally under
  `public/ext/` and rewritten into the HTML/JS, so the site works offline.

## Layout

- `public/` — the static frontend (serve this directory)
- `server.js` — zero-dependency Node static server with route/prerender
  handling, SPA fallback, local answers for TanStack server functions and a
  proxy for `/admin` and `/api` to the Laravel backend
- `server-fns/` — captured JSON responses for the app's server functions, so
  client-side navigation works without the upstream server
- `backend/` — the Laravel content backend and admin panel
- `start.sh` — starts the admin backend (if needed) and then the static site

## Hosting (MySQL + production)

The app is not deployed yet. When a server is ready:

1. **Create the database in DBeaver.** Run `backend/database/mysql-setup.sql`
   against your MySQL/MariaDB server, replacing `CHANGE_ME_STRONG_PASSWORD`
   with a real password (do this in both the SQL and the env file).
2. **Configure the backend.** `cd backend && cp .env.example .env`, then set
   `APP_URL`, `DB_PASSWORD`, `ADMIN_EMAIL` / `ADMIN_PASSWORD`, and generate a
   key with `php artisan key:generate`. `APP_DEBUG` must stay `false`.
3. **Deploy.** Run `./deploy.sh` from the project root. It installs Composer
   dependencies without dev packages, migrates, seeds the admin, and caches
   config/routes/views (`php artisan optimize`).
4. **Serve.** Use PHP-FPM + nginx (never `php artisan serve`). Serve the
   static site from this repo's `public/` and proxy `/admin` and `/api` to
   Laravel. Terminate HTTPS at nginx and set `TRUSTED_PROXIES` to your proxy IP.
5. **Supervise** `php artisan schedule:work` (hourly YouTube sync). A queue
   worker is optional; nothing is queued today.

Example nginx site (adjust paths, socket version and certificate paths):

```nginx
server {
    listen 80;
    server_name your-domain.example;
    return 301 https://$host$request_uri;
}

server {
    listen 443 ssl http2;
    server_name your-domain.example;
    ssl_certificate     /etc/ssl/fullchain.pem;
    ssl_certificate_key /etc/ssl/privkey.pem;

    root /srv/kipanya/public;          # mirrored static frontend
    index index.html;

    add_header X-Content-Type-Options nosniff;
    add_header X-Frame-Options SAMEORIGIN;
    add_header Referrer-Policy strict-origin-when-cross-origin;
    gzip on;
    gzip_types text/css application/javascript application/json image/svg+xml;

    # Extensionless font stylesheet must be served as CSS, not HTML.
    location = /_hercules/font/css2 {
        default_type text/css;
        try_files /_hercules/font/css2/index.html =404;
    }
    location = /_hercules/i { default_type text/plain; return 200 "ok"; }

    # Captured TanStack server-function responses for client-side navigation.
    location ~ ^/_serverFn/(?<fn>[a-f0-9]+)$ {
        default_type application/json;
        add_header x-tss-serialized "true";
        try_files /server-fns/$fn.json @serverfn_default;
    }
    location @serverfn_default {
        default_type application/json;
        add_header x-tss-serialized "true";
        return 200 '{"t":10,"i":0,"p":{"k":["result"],"v":[{"t":2,"s":1}]},"o":0}';
    }

    # Laravel admin + public JSON API.
    location ~ ^/(admin|api) {
        root /srv/kipanya/backend/public;
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
        fastcgi_index index.php;
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $document_root/index.php;
        fastcgi_param SCRIPT_NAME /index.php;
        fastcgi_param REQUEST_URI $request_uri;
        fastcgi_param HTTPS on;
    }

    location / { try_files $uri $uri/ $uri/index.html =404; }
    location ~* \.(js|css|woff2?|png|jpe?g|webp|svg|ico)$ {
        expires 7d;
        add_header Cache-Control "public";
    }
}
```

Example systemd unit for the scheduler:

```ini
[Unit]
Description=Kipanya hourly YouTube sync
After=network.target mysql.service

[Service]
Type=simple
User=www-data
WorkingDirectory=/srv/kipanya/backend
ExecStart=/usr/bin/php artisan schedule:work
Restart=always

[Install]
WantedBy=multi-user.target
```

Security hardening already in the code: login throttled to 5/minute per IP,
API to 60/minute (view increments 10/minute), trusted-proxy header handling,
encrypted/secure session cookies in the production env template, CSRF on all
admin forms, and bcrypt password hashing. Before going public, run
`composer update` in `backend/` (the current lock has audit advisories) and
re-run `./deploy.sh`.

## Notes

- `server.js` maps extensionless paths to `<path>/index.html` so direct visits
  to `/watch/…`, `/themes/…`, etc. show the correct prerendered page before
  React hydrates.
- Video playback uses a YouTube iframe embed, exactly as upstream.
- The upstream "Built with Hercules" badge and its analytics script are
  removed; the local `_hercules/` font files remain.
- Follows, saves, reactions, rewards, navigation, search and theme preference
  are handled by the original app code in the browser.
- The deployed catalog uses a Convex backend that cannot be run here; the
  local equivalent is the Laravel backend and the JSON API above. Prerendered
  pages still carry their data for offline viewing.
- The deployed admin signs in through Hercules Auth on its own origin, which
  cannot authenticate from localhost, so the local admin is the Laravel panel
  described above. Authentication is the one part of the upstream stack that
  was deliberately not recreated.
- `public/ux-*.js` and `public/ux-overrides.css` are local UX/a11y patches from
  the previous mirror. They are kept in the repo but no longer wired into the
  pages, because the updated build changed the markup they targeted.
