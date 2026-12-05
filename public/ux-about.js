/* About CTA: keep Subscribe in the header, make the page CTA a direct email. */
(function () {
  function apply() {
    var buttons = Array.prototype.filter.call(document.querySelectorAll('main button, main a[role="button"]'), function (b) {
      return b.textContent.trim() === 'Subscribe on YouTube';
    });
    buttons.forEach(function (b) {
      b.style.display = 'none';
      if (!document.getElementById('ux-about-email')) {
        var a = document.createElement('a');
        a.id = 'ux-about-email';
        a.className = b.className + ' ux-about-email';
        a.href = 'mailto:hello@kipanya.tv?subject=Hello%20Kipanya';
        a.textContent = 'Email us';
        b.parentNode.insertBefore(a, b.nextSibling);
      }
    });
  }
  window.addEventListener('load', function () { setTimeout(apply, 400); });
  setTimeout(apply, 1200);
})();
