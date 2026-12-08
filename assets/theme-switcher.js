/* Ameinar theme switcher: Normal (default) and five light two-colour themes.
   The choice is stored in localStorage and applied on every page. The switcher
   (an icon-only button) is shown in the navigation bar of every page.

   The exported Elementor pages hard-code colours in many per-widget rules, so
   instead of overriding each one by id this script reads every element's
   ORIGINAL colours once and tags it by role (data-th-bg / -fg / -bd).
   themes.css then recolours those roles. The tags do nothing in Normal. */
(function () {
  'use strict';

  var KEY = 'ameinar-theme';
  var root = document.documentElement;
  var DROP = '<path d="M12 3s6 6.4 6 11a6 6 0 0 1-12 0c0-4.600 6-11 6-11z"/><path d="M9 14.5a3 3 0 0 0 3 3"/>';
  var THEMES = [
    { id: 'normal', label: 'Normal', icon: '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/>' },
    { id: 'navygold', label: 'Navy & Gold', icon: DROP },
    { id: 'navyteal', label: 'Navy & Teal', icon: DROP },
    { id: 'forest', label: 'Forest & Sand', icon: DROP },
    { id: 'maroon', label: 'Maroon & Cream', icon: DROP },
    { id: 'charcoal', label: 'Charcoal & Copper', icon: DROP }
  ];

  function stored() {
    try {
      var t = localStorage.getItem(KEY);
      return THEMES.some(function (x) { return x.id === t; }) ? t : 'normal';
    } catch (e) { return 'normal'; }
  }

  function setAttr(theme) {
    if (theme === 'normal') root.removeAttribute('data-theme');
    else root.setAttribute('data-theme', theme);
  }

  /* ---------- colour reading ---------- */
  function parse(c) {
    var m = /^rgba?\(([\d.]+)[, ]+([\d.]+)[, ]+([\d.]+)(?:[,/ ]+([\d.]+%?))?/.exec(c || '');
    if (!m) return null;
    var r = m[1] / 255, g = m[2] / 255, b = m[3] / 255;
    var a = m[4] === undefined ? 1 : (m[4].slice(-1) === '%' ? parseFloat(m[4]) / 100 : +m[4]);
    var max = Math.max(r, g, b), min = Math.min(r, g, b), d = max - min;
    var l = (max + min) / 2;
    var s = d ? d / (1 - Math.abs(2 * l - 1)) : 0;
    var h = 0;
    if (d) {
      if (max === r) h = ((g - b) / d + 6) % 6;
      else if (max === g) h = (b - r) / d + 2;
      else h = (r - g) / d + 4;
      h *= 60;
    }
    return { h: h, s: s, l: l, a: a, chroma: d };
  }

  /* coral (#ff5e5e) -> acc1, orange (#F8955B) -> acc2 */
  function accent(c) {
    if (c.chroma < 0.4 || c.l < 0.45 || c.l > 0.78) return null;
    if (c.h < 10 || c.h > 350) return 'acc1';
    if (c.h < 35) return 'acc2';
    return null;
  }

  function bgRole(c) {
    if (!c || c.a < 0.35) return null;
    var acc = accent(c);
    if (acc) return acc;
    if (c.l >= 0.985) return 'card';
    if (c.l >= 0.84) return 'alt';
    if (c.l <= 0.2 && c.a > 0.9) return 'deep';
    return null;
  }

  function fgRole(c) {
    if (!c || c.a < 0.35) return null;
    var acc = accent(c);
    if (acc) return acc;
    if (c.chroma > 0.3 && c.h > 190 && c.h < 250 && c.l < 0.5) return 'brand';
    if (c.l < 0.34) return 'ink';
    if (c.l < 0.68 && c.chroma < 0.25) return 'muted';
    return null;
  }

  var SKIP = 'script,style,link,meta,noscript,img,video,iframe,canvas,br,.ameinar-theme,.ameinar-theme *,.ht-ctc,.ht-ctc *,svg *';

  function tag(el) {
    if (el.nodeType !== 1 || el.hasAttribute('data-th-done') || el.matches(SKIP)) return;
    var cs = getComputedStyle(el);
    el.setAttribute('data-th-done', '');

    var bg = bgRole(parse(cs.backgroundColor));
    if (bg) {
      el.setAttribute('data-th-bg', bg);
      if (cs.backgroundImage === 'none') el.setAttribute('data-th-plain', '');
    }

    /* opaque, all-light gradients behave like a flat light surface */
    var img = cs.backgroundImage;
    if (img && img.indexOf('gradient') > -1 && img.indexOf('url(') === -1) {
      var stops = (img.match(/rgba?\([^)]*\)/g) || []).map(parse);
      if (stops.length && stops.every(function (s) { return s && s.a > 0.9 && s.l > 0.84; })) {
        el.setAttribute('data-th-grad', '');
      }
    }

    var fg = fgRole(parse(cs.color));
    if (fg) el.setAttribute('data-th-fg', fg);

    if (parseFloat(cs.borderTopWidth) || parseFloat(cs.borderBottomWidth) ||
        parseFloat(cs.borderLeftWidth) || parseFloat(cs.borderRightWidth)) {
      var side = parseFloat(cs.borderTopWidth) ? cs.borderTopColor :
        parseFloat(cs.borderBottomWidth) ? cs.borderBottomColor :
        parseFloat(cs.borderLeftWidth) ? cs.borderLeftColor : cs.borderRightColor;
      var bd = parse(side);
      if (bd && bd.a > 0.3 && ((bd.l > 0.72 && bd.l < 0.99) || (bd.l < 0.2 && bd.chroma < 0.25))) el.setAttribute('data-th-bd', '');
    }
  }

  /* Tag elements while the page shows its original colours. This runs inside a
     single task, so the temporary switch back to Normal is never painted. */
  function scan(nodes) {
    var current = root.getAttribute('data-theme');
    root.classList.add('th-scan');
    if (current) root.removeAttribute('data-theme');
    nodes.forEach(function (node) {
      tag(node);
      node.querySelectorAll('*').forEach(tag);
    });
    if (current) root.setAttribute('data-theme', current);
    void root.offsetWidth;
    root.classList.remove('th-scan');
  }

  var scanned = false;
  function ensureScanned() {
    if (scanned || !document.body) return;
    scanned = true;
    scan([document.body]);
    var queue = [], pending = false;
    new MutationObserver(function (list) {
      list.forEach(function (m) {
        m.addedNodes.forEach(function (n) { if (n.nodeType === 1) queue.push(n); });
      });
      if (queue.length && !pending) {
        pending = true;
        setTimeout(function () {
          pending = false;
          scan(queue.splice(0).filter(function (n) { return n.isConnected; }));
        }, 60);
      }
    }).observe(document.body, { childList: true, subtree: true });
  }

  /* ---------- switching ---------- */
  var animTimer;
  function apply(theme, animate) {
    if (theme !== 'normal') ensureScanned();
    if (animate) {
      root.classList.add('th-anim');
      void root.offsetWidth;
      clearTimeout(animTimer);
      animTimer = setTimeout(function () { root.classList.remove('th-anim'); }, 450);
    }
    setAttr(theme);
    sync(theme);
  }

  /* ---------- switcher UI (navbar, every page) ---------- */
  var ui;
  function svg(paths) {
    return '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">' + paths + '</svg>';
  }

  function sync(theme) {
    if (!ui) return;
    var t = THEMES.filter(function (x) { return x.id === theme; })[0];
    ui.querySelector('.ameinar-theme-current').innerHTML = svg(t.icon);
    ui.querySelector('.ameinar-theme-toggle').setAttribute('aria-label', 'Theme: ' + t.label + '. Change theme');
    ui.querySelectorAll('[role="menuitemradio"]').forEach(function (b) {
      b.setAttribute('aria-checked', String(b.getAttribute('data-value') === theme));
    });
  }

  function build() {
    var host = document.querySelector('#header .elementor-element-6c3e833 > .elementor-widget-wrap');
    if (!host) return;

    ui = document.createElement('div');
    ui.className = 'ameinar-theme';
    ui.innerHTML =
      '<button type="button" class="ameinar-theme-toggle" aria-haspopup="true" aria-expanded="false" aria-controls="ameinar-theme-menu">' +
        '<span class="ameinar-theme-current"></span>' +
      '</button>' +
      '<div class="ameinar-theme-menu" id="ameinar-theme-menu" role="menu" aria-label="Choose a theme" hidden>' +
        THEMES.map(function (t) {
          return '<button type="button" role="menuitemradio" data-value="' + t.id + '">' +
            '<span class="ameinar-theme-icon ameinar-theme-icon--' + t.id + '">' + svg(t.icon) + '</span>' +
            '<span class="ameinar-theme-label">' + t.label + '</span>' +
            '<span class="ameinar-theme-tick">' + svg('<path d="M20 6 9 17l-5-5"/>') + '</span></button>';
        }).join('') +
      '</div>';
    host.appendChild(ui);

    var toggle = ui.querySelector('.ameinar-theme-toggle');
    var menu = ui.querySelector('.ameinar-theme-menu');
    var items = Array.prototype.slice.call(menu.querySelectorAll('button'));

    function open(state, focus) {
      menu.hidden = !state;
      toggle.setAttribute('aria-expanded', String(state));
      if (state && focus) (menu.querySelector('[aria-checked="true"]') || items[0]).focus();
    }

    toggle.addEventListener('click', function (e) { open(menu.hidden, e.detail === 0); });
    items.forEach(function (b) {
      b.addEventListener('click', function () {
        var value = b.getAttribute('data-value');
        try { localStorage.setItem(KEY, value); } catch (e) {}
        apply(value, true);
        open(false);
        toggle.focus();
      });
    });
    ui.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') { open(false); toggle.focus(); return; }
      if (e.key !== 'ArrowDown' && e.key !== 'ArrowUp') return;
      e.preventDefault();
      if (menu.hidden) { open(true, true); return; }
      var i = items.indexOf(document.activeElement) + (e.key === 'ArrowDown' ? 1 : -1);
      items[(i + items.length) % items.length].focus();
    });
    document.addEventListener('click', function (e) { if (!ui.contains(e.target)) open(false); });
    ui.addEventListener('focusout', function (e) { if (e.relatedTarget && !ui.contains(e.relatedTarget)) open(false); });
  }

  function init() {
    build();
    apply(stored(), false);
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
  else init();

  /* keep other open tabs and back/forward-cached pages in step */
  window.addEventListener('storage', function (e) { if (e.key === KEY) apply(stored(), true); });
  window.addEventListener('pageshow', function (e) { if (e.persisted) apply(stored(), false); });
})();
