/* Watch page: confirm the Share action with a small toast. */
(function () {
  document.addEventListener('click', function (e) {
    var b = e.target.closest && e.target.closest('button');
    if (!b || b.textContent.trim() !== 'Share') return;
    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(window.location.href).catch(function () {});
    }
    var toast = document.getElementById('ux-toast');
    if (!toast) {
      toast = document.createElement('div');
      toast.id = 'ux-toast';
      toast.className = 'ux-toast';
      document.body.appendChild(toast);
    }
    toast.textContent = 'Link copied — share it with a friend';
    toast.classList.add('show');
    clearTimeout(window.__uxToastTimer);
    window.__uxToastTimer = setTimeout(function () { toast.classList.remove('show'); }, 2600);
  }, true);

  function offlineNotice() {
    var player = document.querySelector('[class*="group/player"]');
    if (!player) return;
    var notice = document.getElementById('ux-offline-notice');
    if (!notice) {
      notice = document.createElement('div');
      notice.id = 'ux-offline-notice';
      notice.className = 'ux-offline-notice';
      notice.textContent = 'You are offline — YouTube playback needs a connection. Browsing and saved pages still work.';
      player.appendChild(notice);
    }
    notice.style.display = navigator.onLine ? 'none' : 'flex';
  }
  window.addEventListener('load', function () { setTimeout(offlineNotice, 400); });
  window.addEventListener('offline', offlineNotice);
  window.addEventListener('online', offlineNotice);
  setTimeout(offlineNotice, 1200);

  function removeExtras() {
    var link = document.getElementById('ux-youtube-link');
    if (link) link.remove();
    var reactions = document.querySelector('[role="group"][aria-label="React to this video"]');
    if (reactions) reactions.style.display = 'none';
    var off = Array.prototype.find.call(document.querySelectorAll('div'), function (d) {
      return d.children.length === 0 && d.textContent.trim() === 'Comments are off';
    });
    if (off) {
      var section = off.closest('section') || off.parentElement;
      if (section) section.style.display = 'none';
    }
  }
  window.addEventListener('load', function () { setTimeout(removeExtras, 500); });
  setTimeout(removeExtras, 1300);
})();
