/* Contact form UX improvements, applied after React hydration. */
(function () {
  function init() {
    var form = document.querySelector('form[novalidate]');
    if (!form) return;
    form.removeAttribute('novalidate');
    ['name', 'email', 'message'].forEach(function (id) {
      var field = document.getElementById(id);
      if (field) field.required = true;
    });
    if (!document.getElementById('ux-contact-fallback')) {
      var link = document.createElement('a');
      link.id = 'ux-contact-fallback';
      link.className = 'ux-contact-fallback';
      link.href = 'mailto:hello@kipanya.tv?subject=Hello%20Kipanya';
      link.textContent = 'Or email hello@kipanya.tv directly ↗';
      form.parentElement.appendChild(link);
    }
  }
  window.addEventListener('load', function () { setTimeout(init, 500); });
  setTimeout(init, 1300);
})();
