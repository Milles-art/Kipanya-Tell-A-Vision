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
})();
