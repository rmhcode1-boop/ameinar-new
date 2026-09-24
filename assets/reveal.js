/* Scroll reveal for the custom pages (service pages + About Us certificate).
   Marks elements from the per-page config below, then adds .is-in as they enter the
   viewport; assets/motion.css does the motion. One IntersectionObserver, no library,
   nothing keeps running after an element has been revealed. */
(function () {
  var root = document.documentElement;

  // up:       text blocks that fade + rise
  // imgs:     photo containers; each figure inside (or the container itself, if it is
  //           a figure) gets the clip reveal, later figures slightly delayed
  // stagger:  groups whose children fade + rise one after another
  var CONFIG = [
    { page: '.svc-page',
      up: '.svc-head, .svc-split > div:not(.svc-collage):not(.svc-duo), .svc-crosslink, .svc-cta .svc-wrap',
      imgs: '.svc-collage, .svc-duo',
      stagger: '.svc-grid, .svc-steps, .svc-facts' },
    { page: '.bim-page',
      up: '.bim-head, .bim-split-text, .bim-cap-text, .bim-featured > div, .bim-industries, .bim-cta .bim-wrap',
      imgs: '.bim-split-media, .bim-cap-media',
      stagger: '.bim-grid' },
    { page: '.sq-page',
      up: '.sq-split-text, .sq-statement, .sq-closing-text',
      imgs: '.sq-collage, .sq-duo',
      stagger: '.sq-steps, .sq-points' },
    { page: '.cert-section',
      up: '.cert-head, .cert-info',
      imgs: '.cert-frame',
      stagger: '' },
    { page: '.svh-jumpnav', self: true }
  ];

  // A page type can appear more than once (e.g. the combined Services page nests
  // two .svc-page sections), so every match is set up, not just the first.
  var pages = CONFIG.filter(function (c) { return document.querySelector(c.page); });
  if (!pages.length || !('IntersectionObserver' in window) ||
      window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    root.classList.remove('reveal-anim');
    return;
  }

  function mark(el, type, delay) {
    el.setAttribute('data-reveal', type);
    if (delay) el.style.setProperty('--reveal-delay', delay + 'ms');
  }
  function each(scope, sel, fn) {
    if (sel) Array.prototype.forEach.call(scope.querySelectorAll(sel), fn);
  }

  var targets = [];
  pages.forEach(function (c) {
    Array.prototype.forEach.call(document.querySelectorAll(c.page), function (scope) {
      if (c.self) { mark(scope, 'up'); targets.push(scope); return; }
      each(scope, c.up, function (el) { mark(el, 'up'); targets.push(el); });
      each(scope, c.imgs, function (group) {
        var figs = group.matches('figure') ? [group] : group.querySelectorAll('figure');
        Array.prototype.forEach.call(figs, function (fig, i) { mark(fig, 'img', i * 180); });
        // Observe an unclipped element: a fully clipped figure never counts as visible.
        var watch = group.matches('figure') ? group.parentElement : group;
        if (!watch.hasAttribute('data-reveal-group')) {
          watch.setAttribute('data-reveal-group', '');
          targets.push(watch);
        }
      });
      each(scope, c.stagger, function (group) {
        Array.prototype.forEach.call(group.children, function (card, i) {
          mark(card, 'up', Math.min(i, 5) * 90);
          targets.push(card);
        });
      });
    });
  });

  function reveal(el) {
    if (el.hasAttribute('data-reveal')) el.classList.add('is-in');
    if (!el.hasAttribute('data-reveal-group')) return;
    Array.prototype.forEach.call(el.querySelectorAll('[data-reveal="img"]'), function (fig) {
      fig.classList.add('is-in');
      // Drop the clip once revealed so shadows and hover effects render normally.
      fig.addEventListener('transitionend', function done(e) {
        if (e.target !== fig || e.propertyName !== 'clip-path') return;
        fig.classList.add('is-done');
        fig.removeEventListener('transitionend', done);
      });
    });
  }

  var io = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (!entry.isIntersecting) return;
      io.unobserve(entry.target);
      reveal(entry.target);
    });
  }, { rootMargin: '0px 0px -8% 0px', threshold: 0.12 });

  targets.forEach(function (el) { io.observe(el); });
  root.classList.add('reveal-ready');
})();
