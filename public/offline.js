/* Graceful notice when a watch page is loaded without internet.
   The site itself is local, but video streams come from YouTube. */
(function () {
  function show() {
    if (document.getElementById("offline-notice")) return;
    var el = document.createElement("div");
    el.id = "offline-notice";
    el.setAttribute("role", "status");
    el.style.cssText =
      "position:fixed;bottom:18px;left:50%;transform:translateX(-50%);z-index:9999;" +
      "max-width:min(92vw,560px);background:#111611;color:#f5f3ea;padding:12px 20px;" +
      "border-radius:999px;font:600 13px/1.4 Outfit,ui-sans-serif,sans-serif;" +
      "box-shadow:0 10px 35px rgba(0,0,0,.45);text-align:center";
    el.textContent =
      "You're offline — video playback streams from YouTube. Reconnect to watch.";
    document.body.appendChild(el);
  }
  function hide() {
    var el = document.getElementById("offline-notice");
    if (el) el.remove();
  }
  if (!navigator.onLine) show();
  window.addEventListener("offline", show);
  window.addEventListener("online", hide);
})();
