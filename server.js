#!/usr/bin/env node
/* Static server for the locally mirrored Kipanya Tell A Vision app. */
const http = require("http");
const fs = require("fs");
const path = require("path");

const PORT = Number(process.env.PORT || 5180);
const PUBLIC = path.join(__dirname, "public");

const MIME = {
  ".html": "text/html; charset=utf-8",
  ".txt": "text/plain; charset=utf-8",
  ".xml": "application/xml; charset=utf-8",
  ".js": "text/javascript; charset=utf-8",
  ".css": "text/css; charset=utf-8",
  ".json": "application/json; charset=utf-8",
  ".svg": "image/svg+xml",
  ".png": "image/png",
  ".jpg": "image/jpeg",
  ".jpeg": "image/jpeg",
  ".webp": "image/webp",
  ".gif": "image/gif",
  ".ico": "image/x-icon",
  ".woff": "font/woff",
  ".woff2": "font/woff2",
  ".ttf": "font/ttf",
  ".map": "application/json",
};

function safeJoin(base, target) {
  const p = path.normalize(path.join(base, target));
  return p.startsWith(base) ? p : null;
}

// The prerendered HTML contains a relative timestamp captured at mirror time.
// Refresh it so client hydration sees the same text and React stays quiet.
const PREMIERE_AT = Date.parse("2026-11-22T05:00:00Z");
function freshen(html) {
  const hours = Math.round((Date.now() - PREMIERE_AT) / 3600000);
  if (hours < 1) return html;
  return html.replace(/\d+\s+hours?\s+ago/g, `${hours} ${hours === 1 ? "hour" : "hours"} ago`);
}

const server = http.createServer((req, res) => {
  let urlPath;
  try {
    urlPath = decodeURIComponent(new URL(req.url, "http://localhost").pathname);
  } catch {
    urlPath = "/";
  }
  if (urlPath === "/") urlPath = "/index.html";

  // Hercules badge beacon; upstream 404s it. Answer locally to keep console clean.
  if (urlPath === "/_hercules/i") {
    res.writeHead(200, { "Content-Type": "text/plain; charset=utf-8" });
    res.end("ok");
    return;
  }

  // TanStack server functions: the live app answers these with serialized JSON.
  // Captured responses are served locally so client-side navigation works offline.
  if (urlPath.startsWith("/_serverFn/")) {
    const hash = path.basename(urlPath);
    const saved = path.join(__dirname, "server-fns", `${hash}.json`);
    const body = fs.existsSync(saved)
      ? fs.readFileSync(saved, "utf8")
      : '{"t":10,"i":0,"p":{"k":["result"],"v":[{"t":2,"s":1}]},"o":0}';
    req.resume();
    res.writeHead(200, {
      "Content-Type": "application/json",
      "x-tss-serialized": "true",
      "Cache-Control": "no-cache",
    });
    res.end(body);
    return;
  }

  let filePath = safeJoin(PUBLIC, urlPath);
  if (!filePath) {
    res.writeHead(403).end("Forbidden");
    return;
  }

  // Serve real files first (some image URLs have no file extension).
  let notFound = false;
  const isRealFile = fs.existsSync(filePath) && fs.statSync(filePath).isFile();
  if (!isRealFile) {
    // Extensionless paths are app routes -> prerendered <route>/index.html
    const last = urlPath.split("/").pop();
    if (!last.includes(".")) {
      const routeFile = safeJoin(PUBLIC, urlPath.replace(/\/+$/, "") + "/index.html");
      if (routeFile && fs.existsSync(routeFile) && fs.statSync(routeFile).isFile()) {
        filePath = routeFile;
      } else if (fs.existsSync(filePath) && fs.statSync(filePath).isDirectory()) {
        filePath = path.join(filePath, "index.html");
      } else {
        notFound = true;
      }
    }
  }

  if (notFound || !fs.existsSync(filePath) || !fs.statSync(filePath).isFile()) {
    const notFoundPage = path.join(PUBLIC, "404.html");
    filePath = fs.existsSync(notFoundPage) ? notFoundPage : path.join(PUBLIC, "index.html");
  }
  const status = notFound ? 404 : 200;

  const ext = path.extname(filePath).toLowerCase();
  let contentType = MIME[ext] || "application/octet-stream";
  // The upstream font stylesheet has an extensionless URL, mirrored as
  // _hercules/font/css2/index.html — serve it as CSS, not HTML.
  if (filePath.endsWith(path.join("_hercules", "font", "css2", "index.html"))) {
    contentType = "text/css; charset=utf-8";
  }
  // Downloaded CDN avatars can have no extension; they are JPEGs.
  if (!ext && filePath.includes(path.sep + "ext" + path.sep)) contentType = "image/jpeg";
  res.writeHead(status, {
    "Content-Type": contentType,
    "Cache-Control": "no-cache",
  });
  if (ext === ".html" && contentType.startsWith("text/html")) {
    res.end(freshen(fs.readFileSync(filePath, "utf8")));
  } else {
    fs.createReadStream(filePath).pipe(res);
  }
});

server.listen(PORT, "0.0.0.0", () => {
  console.log(`Kipanya Video Hub running at http://localhost:${PORT}`);
});
