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
