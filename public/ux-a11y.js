/* Post-hydration accessibility fixes for pages whose markup React controls. */
(function () {
  function fix() {
    document.querySelectorAll('a[aria-label="Kipanya Tell A Vision home"]').forEach(function (a) {
      a.removeAttribute('aria-label');
    });
    document.querySelectorAll('button[role="combobox"]').forEach(function (b) {
      if (!b.getAttribute('aria-label')) {
        var label = b.parentElement && b.parentElement.querySelector('label');
        b.setAttribute('aria-label', (label && label.textContent.trim()) || 'Select');
      }
    });
  }
  window.addEventListener('load', function () { setTimeout(fix, 400); });
  setTimeout(fix, 1200);
})();
