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

  function youtubeLink() {
    var player = document.querySelector('[class*="group/player"]');
    var id = window.location.pathname.split('/').filter(Boolean).pop();
    if (!id || !/^[\w-]{11}$/.test(id)) return;
    var a = document.getElementById('ux-youtube-link');
    if (!a) {
      a = document.createElement('a');
      a.id = 'ux-youtube-link';
      a.className = 'ux-youtube-link';
      a.href = 'https://www.youtube.com/watch?v=' + id + '#comments';
      a.target = '_blank';
      a.rel = 'noopener noreferrer';
      a.textContent = 'Join the conversation on YouTube ↗';
    }
    var off = Array.prototype.find.call(document.querySelectorAll('div'), function (d) {
      return d.children.length === 0 && d.textContent.trim() === 'Comments are off';
    });
    var section = off ? (off.closest('section') || off.parentElement) : null;
    if (section) {
      Array.prototype.forEach.call(section.children, function (child) {
        if (child !== a) child.style.display = 'none';
      });
      if (a.parentElement !== section) section.appendChild(a);
    } else if (player && a.parentElement !== player.parentNode) {
      player.parentNode.insertBefore(a, player.nextSibling);
    }
  }
  window.addEventListener('load', function () { setTimeout(youtubeLink, 500); });
  setTimeout(youtubeLink, 1300);
})();
