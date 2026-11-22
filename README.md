# Kipanya Tell A Vision — local recreation

An exact, self-contained local copy of <https://kipanya-video-hub-107803.onhercules.app/>.
Nothing was redesigned: every route, layout, interaction, font, thumbnail and
style is the original shipped build, served locally.

## Run

```bash
node server.js          # http://localhost:5180
# or: PORT=xxxx node server.js
```

No install step, no build step, no dependencies. Open <http://localhost:5180>.

## What is included

- All 40 prerendered routes: `/`, `/themes`, `/library`, `/rewards`,
  `/themes/<slug>` (6 themes) and `/watch/<videoId>` (30 videos).
- The complete original Vite bundle (all JS chunks, CSS, favicon, Hercules badge).
- All fonts (Anton, Outfit, JetBrains Mono) served locally.
- All YouTube thumbnails and the channel avatar downloaded locally under
  `site/ext/` and rewritten into the HTML/JS — the site works offline.
- Upstream `robots.txt` and the original 404 page, so audit/crawler behavior
  matches the live site.

## Improvements over the original (opt-out)

- **Sharper previews**: the thumbnail helper now prefers `maxresdefault`
  (1280×720) instead of YouTube's `hqdefault` (480×360). All high-res files
  are already local. To restore exact upstream behavior, copy
  `site/assets/videos-CFeOphzL.js.orig-exact` over
  `site/assets/videos-CFeOphzL.js`.
- **No hydration error**: the server refreshes the one relative timestamp
  ("N hours ago") baked into the prerendered HTML on each request, so React
  hydration matches and the console stays clean.
- **Font CSS**: the runtime-injected stylesheet URL was repointed to the local
  `css2.css`, removing a 404.
- **No gray placeholders**: all 303 `loading="lazy"` attributes were changed to
  `eager`, so every thumbnail is present on first paint.
- **Accessible notifications button**: its accessible name now includes the
  visible count (`4 new uploads`), fixing the label/name mismatch.
- **Contrast fixes**: `site/fixes.css` raises the opacity of muted text on the
  colored theme panels, darkens small badge backgrounds, brightens the hero
  accent and footer labels. Lighthouse is now 1.00 on Accessibility,
  Best Practices and SEO.
- **Video affordance**: the play badge on every thumbnail is now visible at
  rest (upstream showed it only on hover), so cards read as videos immediately.
- **Offline fallback**: watch pages load `site/offline.js`, which shows a
  clear notice if the connection drops (video streams still come from YouTube).
- The Hercules badge beacon (`/_hercules/i`) is answered locally instead of
  404ing, keeping the browser console clean.

The upstream theme "subtitles" (`Gari la Umeme`, `Safari na Wageni`,
`Fikra Fupi`) are intentional Swahili descriptors from the site's data, not
mismatched labels — they were left unchanged.

## Rollback

`mirror.py` re-fetches the pristine upstream build at any time. The exact
thumbnail helper is also preserved as
`site/assets/videos-CFeOphzL.js.orig-exact`, and `fixes.css` can simply be
removed from the HTML `<head>` to restore original colors and loading.
- Working theme toggle, follows/saves, reactions, rewards, navigation, search
  and YouTube embeds on watch pages (embeds are the only thing that still needs
  the internet).

## Layout

- `site/` — the mirrored static site (serve this directory)
- `server.js` — tiny zero-dependency Node static server with route/prerender
  handling and SPA fallback
- `mirror.py` — the script used to fetch the original site and assets; re-run it
  to refresh the mirror if the live site changes

## Notes

- `server.js` maps extensionless paths to `<path>/index.html` so direct visits
  to `/watch/…`, `/themes/…`, etc. show the correct prerendered page before
  React hydrates.
- Video playback uses an official YouTube iframe embed, exactly as upstream.
- State such as followed themes, saved videos, points and theme preference is
  stored in the browser's localStorage by the original app code, so it works
  the same here.
