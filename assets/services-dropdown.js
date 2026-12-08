/* Desktop: hover opens the sub tabs and clicking "Services" opens its page.
   Touch devices (no hover): first tap toggles the sub tabs instead. */
var canHover = window.matchMedia && window.matchMedia('(hover: hover)').matches;
document.addEventListener('click', function (e) {
  var link = e.target.closest && e.target.closest('.ameinar-dd > a');
  var open = document.querySelectorAll('.ameinar-dd.is-open');
  if (link) {
    if (canHover) return;
    var li = link.parentNode, was = li.classList.contains('is-open');
    open.forEach(function (o) { o.classList.remove('is-open'); });
    if (!was) { e.preventDefault(); li.classList.add('is-open'); link.setAttribute('aria-expanded', 'true'); }
    return;
  }
  open.forEach(function (o) { o.classList.remove('is-open'); });
});

/* Mobile drawer: an arrow beside every item that has a sub menu. The arrow
   opens and closes the list; the name still goes to its page. The theme clones
   this nav into the drawer, so the buttons are added to the original here. */
function amAddArrows() {
  document.querySelectorAll('.wdt-primary-nav li').forEach(function (li) {
    var link = li.querySelector(':scope > a');
    if (!link || !li.querySelector(':scope > ul.sub-menu') || li.querySelector(':scope > .am-sub-toggle')) return;
    var btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'am-sub-toggle';
    btn.setAttribute('aria-expanded', 'false');
    btn.setAttribute('aria-label', 'Show ' + link.textContent.trim() + ' sub menu');
    li.insertBefore(btn, link.nextSibling);
  });
}
if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', amAddArrows);
else amAddArrows();

/* capture phase, so the theme's own handlers on these links never run */
document.addEventListener('click', function (e) {
  if (!e.target.closest || !e.target.closest('.mobile-menu')) return;
  var btn = e.target.closest('.am-sub-toggle');
  if (btn) {
    e.preventDefault();
    e.stopPropagation();
    btn.setAttribute('aria-expanded', String(btn.parentNode.classList.toggle('am-open')));
  } else if (e.target.closest('.menu-item-has-children > a')) {
    e.stopPropagation();
  }
}, true);

/* The menu icon is <a href="#">. On pages with <base href="/"> that points at
   the home page, so stop the link and let the theme just open the drawer. */
document.addEventListener('click', function (e) {
  if (e.target.closest && e.target.closest('a.menu-trigger')) e.preventDefault();
}, true);
