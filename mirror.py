#!/usr/bin/env python3
"""Mirror the deployed Kipanya Video Hub into a self-contained static site."""
import os, re, urllib.request, urllib.parse, hashlib, sys

BASE = "https://kipanya-video-hub-107803.onhercules.app"
ROOT = os.path.dirname(os.path.abspath(__file__))
SITE = os.path.join(ROOT, "site")
UA = {"User-Agent": "Mozilla/5.0"}

os.makedirs(SITE, exist_ok=True)

def fetch(url, binary=False):
    req = urllib.request.Request(url, headers=UA)
    with urllib.request.urlopen(req, timeout=30) as r:
        data = r.read()
        return data if binary else data.decode("utf-8", "replace")

def local_path_for(url):
    u = urllib.parse.urlparse(url)
    p = urllib.parse.unquote(u.path)
    if not p or p == "/":
        p = "/index.html"
    # route paths have no file extension -> save as directory/index.html
    if "." not in p.rsplit("/", 1)[-1]:
        p = p.rstrip("/") + "/index.html"
    return os.path.join(SITE, p.lstrip("/"))

def save(url, binary=False, force=False):
    path = local_path_for(url)
    if os.path.exists(path) and not force:
        return path, False
    os.makedirs(os.path.dirname(path), exist_ok=True)
    data = fetch(url, binary)
    with open(path, "wb") as f:
        f.write(data if binary else data.encode("utf-8"))
    print("saved", url, "->", os.path.relpath(path, SITE))
    return path, True

# ---------------------------------------------------------------- routes
start_routes = [
    "/", "/themes", "/library", "/rewards",
    "/themes/kalamu", "/themes/asilimia-10", "/themes/watafutaji",
    "/themes/kaypee-joint", "/themes/matukio", "/themes/fikra",
]
routes = set(start_routes)
assets = set()
ext_images = set()
processed = set()

ASSET_EXT = re.compile(r"\.(js|css|ico|woff2?|png|jpe?g|svg|webp|gif|json|map)(\?|$)", re.I)

while routes:
    route = routes.pop()
    if route in processed:
        continue
    processed.add(route)
    url = BASE + route
    path, _ = save(url)
    html = open(path, encoding="utf-8").read()

    for m in re.finditer(r'(?:href|src)="([^"]+)"', html):
        ref = m.group(1).replace("&amp;", "&")
        if ref.startswith("/") and not ref.startswith("//"):
            p = ref.split("?", 1)[0]
            if ASSET_EXT.search(p) or p.startswith("/assets/") or p.startswith("/_hercules/"):
                assets.add(BASE + ref)
            elif p not in processed and len(p) < 120:
                routes.add(p)
        elif ref.startswith("https://i.ytimg.com/") or ref.startswith("https://yt3.googleusercontent.com/"):
            ext_images.add(ref)

    for m in re.finditer(r'href="(/assets/[^"]+\.js)"', html):
        assets.add(BASE + m.group(1))

print("routes:", len(processed), "assets:", len(assets), "images:", len(ext_images))

# ---------------------------------------------------------------- assets
for url in sorted(assets):
    try:
        save(url)
    except Exception as e:
        print("FAILED asset", url, e)

# Parse CSS for font/image urls and download them
for dirpath, _, files in os.walk(SITE):
    for name in files:
        if not name.endswith(".css"):
            continue
        fpath = os.path.join(dirpath, name)
        css = open(fpath, encoding="utf-8").read()
        for m in re.finditer(r"url\((?:'|\")?([^)'\"]+)(?:'|\")?\)", css):
            ref = m.group(1).strip()
            if ref.startswith("data:"):
                continue
            target = urllib.parse.urljoin(BASE + "/_hercules/font/css2", ref)
            try:
                save(target, binary=True)
            except Exception as e:
                print("FAILED css url", target, e)

# ------------------------------------------------- external images locally
def ext_local_path(url):
    u = urllib.parse.urlparse(url)
    return os.path.join(SITE, "ext", u.netloc, u.path.lstrip("/"))

# collect all image URLs from all downloaded text files
text_files = []
for dirpath, _, files in os.walk(SITE):
    for name in files:
        if name.endswith((".html", ".js", ".css")):
            text_files.append(os.path.join(dirpath, name))

for fpath in text_files:
    txt = open(fpath, encoding="utf-8", errors="replace").read()
    for m in re.finditer(r"https://(?:i\.ytimg\.com|yt3\.googleusercontent\.com)/[^\s\"'`)]+", txt):
        ext_images.add(m.group(0))

# all video thumbnails (hq + max) from the video data chunk
for fpath in text_files:
    if "videos-" in fpath:
        txt = open(fpath, encoding="utf-8", errors="replace").read()
        ids = set(re.findall(r"id:`([A-Za-z0-9_-]{11})`", txt))
        print("video ids found:", len(ids))
        for vid in ids:
            for variant in ("hqdefault", "maxresdefault", "mqdefault", "sddefault"):
                ext_images.add(f"https://i.ytimg.com/vi/{vid}/{variant}.jpg")

print("downloading", len(ext_images), "external images")
for url in sorted(ext_images):
    path = ext_local_path(url)
    if os.path.exists(path):
        continue
    try:
        os.makedirs(os.path.dirname(path), exist_ok=True)
        data = fetch(url, binary=True)
        with open(path, "wb") as f:
            f.write(data)
    except Exception as e:
        print("FAILED image", url, e)

# ------------------------------------------------ rewrite external hosts
for fpath in text_files:
    txt = open(fpath, encoding="utf-8", errors="replace").read()
    new = txt.replace("https://i.ytimg.com/", "/ext/i.ytimg.com/")
    new = new.replace("https://yt3.googleusercontent.com/", "/ext/yt3.googleusercontent.com/")
    if new != txt:
        with open(fpath, "w", encoding="utf-8") as f:
            f.write(new)

print("done")
