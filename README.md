# Kipanya Tell A Vision — local recreation

A self-contained local copy of <https://kipanya-vision-048876.onhercules.app/>.
All routes, layouts, fonts, scripts, thumbnails and styles are served locally;
only YouTube video playback still needs the internet.

## Run

```bash
node server.js          # http://localhost:5180
# or: PORT=xxxx node server.js
```

No install step, no build step, no dependencies.

## What is included

- 43 prerendered routes: `/`, `/themes`, `/library`, `/trending`, `/about`,
  `/contact`, 6 theme pages and 30 watch pages, plus a 404 fallback.
- The complete shipped JS/CSS bundles, favicon and fonts, including
  `_hercules/` assets used by the original build.
- All YouTube thumbnails and channel avatars downloaded locally under
  `public/ext/` and rewritten into the HTML/JS, so the site works offline.

## Layout

- `public/` — the static frontend (serve this directory)
- `server.js` — zero-dependency Node static server with route/prerender
  handling, SPA fallback and local answers for TanStack server functions
- `server-fns/` — captured JSON responses for the app's server functions, so
  client-side navigation works without the upstream server

## Notes

- `server.js` maps extensionless paths to `<path>/index.html` so direct visits
  to `/watch/…`, `/themes/…`, etc. show the correct prerendered page before
  React hydrates.
- Video playback uses a YouTube iframe embed, exactly as upstream.
- The upstream "Built with Hercules" badge and its analytics script are
  removed; the local `_hercules/` font files remain.
- Follows, saves, reactions, rewards, navigation, search and theme preference
  are handled by the original app code in the browser.
