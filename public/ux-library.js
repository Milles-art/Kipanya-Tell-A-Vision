/* Library UX improvements, applied after React hydration. */
(function () {
  function apply() {
    var note = Array.prototype.find.call(document.querySelectorAll('p'), function (p) {
      return p.textContent.trim() === 'Saved on this device. No account needed.';
    });
    if (note && !note.dataset.uxDone) {
      note.textContent = 'Saved on this device only — clearing browser data removes it. No account needed.';
      note.dataset.uxDone = '1';
    }

    var list = document.querySelector('[role="tablist"]');
    if (!list) return;
    var help = document.getElementById('ux-library-help');
    if (!help) {
      help = document.createElement('p');
      help.id = 'ux-library-help';
      help.className = 'ux-library-help';
      list.parentNode.insertBefore(help, list.nextSibling);
    }
    help.textContent = 'Saved = bookmarked episodes · Watched = your history · Following = themes you follow.';

    var tabs = Array.prototype.slice.call(list.querySelectorAll('[role="tab"]'));
    var counts = tabs.map(function (t) {
      var m = t.textContent.match(/\((\d+)\)/);
      return { name: t.textContent.replace(/\s*\(\d+\)/, '').trim(), n: m ? Number(m[1]) : 0, el: t };
    });
    var saved = counts.filter(function (c) { return c.name === 'Saved'; })[0];
    var others = counts.filter(function (c) { return c.name !== 'Saved' && c.n > 0; });
    var hint = document.getElementById('ux-library-hint');
    var savedActive = saved && saved.el.getAttribute('aria-selected') === 'true';
    if (saved && savedActive && saved.n === 0 && others.length) {
      if (!hint) {
        hint = document.createElement('p');
        hint.id = 'ux-library-hint';
        hint.className = 'ux-library-hint';
        help.parentNode.insertBefore(hint, help.nextSibling);
      }
      var target = others[0];
      hint.textContent = 'You have ' + target.n + ' ' + target.name.toLowerCase() + ' item' + (target.n === 1 ? '' : 's') + ' — ';
      var btn = document.createElement('button');
      btn.type = 'button';
      btn.textContent = 'View ' + target.name.toLowerCase();
      btn.addEventListener('click', function () { target.el.click(); });
      hint.appendChild(btn);
    } else if (hint) {
      hint.remove();
    }
  }

  window.addEventListener('load', function () { setTimeout(apply, 400); });
  setTimeout(apply, 1200);
  document.addEventListener('click', function (e) {
    if (e.target.closest && e.target.closest('[role="tab"]')) setTimeout(apply, 250);
  }, true);
})();
