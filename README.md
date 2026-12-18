# Kipanya Tell A Vision

The Kipanya Tell A Vision website and admin panel, served by one Laravel app
(`backend/`) backed by MySQL. The public pages are Blade views rendered from
the database, so content edited in the admin shows up on the site immediately.

## Run

```bash
./local-mysql.sh        # start MariaDB on 127.0.0.1:3307 (first time: create DB/user)
cd backend && php artisan migrate --seed   # create tables + seed content/admin
cd .. && ./start.sh     # http://localhost:5180 (site, admin, API, scheduler)
```

`start.sh` runs `php artisan serve` on port 5180 (override with `PORT`) and
starts the hourly YouTube sync scheduler. In production use PHP-FPM + nginx
instead (see [Hosting](#hosting)).

### Local MySQL

A dedicated local instance (so it can coexist with any system MySQL) is
managed by `./local-mysql.sh`:

```bash
./local-mysql.sh    # creates/starts MariaDB on 127.0.0.1:3307 and the kipanya DB/user
cd backend && php artisan migrate
```

`backend/.env` already points at it (`DB_PORT=3307`, database `kipanya`, user
`kipanya`). To browse it in DBeaver, create a MySQL connection with host
`127.0.0.1`, port `3307`, user `kipanya` and the password from `.env`. The data
directory lives in `/tmp/opencode/mysql-data`; if it is wiped on reboot, rerun
`./local-mysql.sh` and `php artisan migrate --seed`.

## Content

- The catalog captured from the original site lives in
  `backend/database/data/content.json` and is imported by
  `php artisan db:seed --class=MirroredContentSeeder`.
- `php artisan kipanya:ingest-youtube-videos` syncs new uploads from the active
  YouTube playlist feeds; it runs hourly via the scheduler.
- New videos can also be added manually in the admin by YouTube link.

## Admin

The admin lives at <http://localhost:5180/admin> and signs in at
`/admin/login`. Credentials come from `ADMIN_EMAIL` / `ADMIN_PASSWORD` in
`backend/.env` (the local admin password was rotated; read it from `.env`).
The account is created by `php artisan db:seed --class=AdminUserSeeder`.

It has dashboard stats, latest uploads, feature/hide toggles, video editing
(title, description, theme, visibility), add-by-YouTube-link, remove video,
theme cards with colors, theme detail with add-videos, YouTube sync and a sync
log.

## Public site

| Route | Page |
|---|---|
| `/` | Home: featured video, new uploads, theme shelves, most-watched chart |
| `/themes` | All themes with collages and episode counts |
| `/themes/{slug}` | Theme page with sortable episode list |
| `/trending` | Chart ranked by views, filterable by theme |
| `/watch/{youtubeId}` | Watch page (YouTube embed, increments the view counter) |
| `/about` | Editorial page |
| `/contact` | Editorial page plus the contact form (emails `CONTACT_EMAIL`) |
| `/sitemap.xml`, `/robots.txt` | SEO: generated sitemap and robots pointing at it |

Hidden videos and inactive themes return 404, so the admin visibility toggles
control the public site directly.

## Backend API

The Laravel app also exposes a public JSON API (no auth):

| Endpoint | Purpose |
|---|---|
| `GET /api/videos` | Visible videos; `status=all|visible|featured|hidden`, `theme=<slug>`, `q=`, `include_hidden=1`, `per_page=` |
| `GET /api/videos/{id}` | One video with its theme |
| `POST /api/videos/{id}/views` | Increment the view counter (throttled to 10/min) |
| `GET /api/themes` | Themes with video counts and collage videos |
| `GET /api/themes/{id}` | One theme with all its videos |
| `GET /api/stats` | Catalogue totals, total views and last sync |

The RSS feed gateway fetches every active playlist in parallel, keeps admin
edits to theme/visibility intact, and records each run in the sync log.

## Layout

- `backend/` — the Laravel app: public Blade site, admin panel, JSON API and
  the YouTube ingestion command
- `backend/public/` — web root (site CSS, fonts, thumbnails and `ext/` images)
- `backend/resources/views/public/` — the public site templates
- `backend/database/data/content.json` — captured catalog for seeding
- `start.sh` / `local-mysql.sh` / `deploy.sh` — local start, local DB, hosting prep

## Hosting

1. **Create the database in DBeaver.** Run `backend/database/mysql-setup.sql`
   against your MySQL/MariaDB server, replacing `CHANGE_ME_STRONG_PASSWORD`
   with a real password (do this in both the SQL and the env file).
2. **Configure the app.** `cd backend && cp .env.example .env`, then set
   `APP_URL`, `DB_PASSWORD`, `ADMIN_EMAIL` / `ADMIN_PASSWORD`, and generate a
   key with `php artisan key:generate`. `APP_DEBUG` must stay `false`.
   For contact-form delivery set `MAIL_MAILER=smtp` with your provider's
   `MAIL_HOST` / `MAIL_PORT` / `MAIL_USERNAME` / `MAIL_PASSWORD` /
   `MAIL_SCHEME`, a real `MAIL_FROM_ADDRESS`, and `CONTACT_EMAIL` (the inbox
   that should receive messages; defaults to `ADMIN_EMAIL`).
3. **Deploy.** Run `./deploy.sh` from the project root. It installs Composer
   dependencies without dev packages, migrates, seeds the admin, and caches
   config/routes/views (`php artisan optimize`).
4. **Serve.** Use PHP-FPM + nginx (never `php artisan serve`). The web root is
   `backend/public`; every route goes through `index.php`. Terminate HTTPS at
   nginx and set `TRUSTED_PROXIES` to your proxy IP.
5. **Supervise** `php artisan schedule:work` (hourly YouTube sync and the
   nightly database backup to `storage/app/backups`, keeping 7 dumps). A queue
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

    root /srv/kipanya/backend/public;
    index index.php;

    add_header X-Content-Type-Options nosniff;
    add_header X-Frame-Options SAMEORIGIN;
    add_header Referrer-Policy strict-origin-when-cross-origin;
    gzip on;
    gzip_types text/css application/javascript application/json image/svg+xml;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include fastcgi_params;
        fastcgi_pass unix:/run/php/php8.5-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        fastcgi_param HTTPS on;
    }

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
`composer update` in `backend/` and re-run `./deploy.sh`.
