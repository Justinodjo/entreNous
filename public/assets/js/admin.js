// Administration : menu hamburger sous 900 px.
document.addEventListener('DOMContentLoaded', function () {
  var side = document.querySelector('.side');
  var toggle = document.querySelector('[data-side-toggle]');
  if (!side || !toggle) { return; }
  var setOpen = function (open) {
    side.classList.toggle('is-open', open);
    toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    toggle.setAttribute('aria-label', open ? 'Fermer le menu' : 'Ouvrir le menu');
  };
  toggle.addEventListener('click', function () { setOpen(!side.classList.contains('is-open')); });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && side.classList.contains('is-open')) { setOpen(false); toggle.focus(); }
  });
  window.matchMedia('(min-width: 900px)').addEventListener('change', function (e) { if (e.matches) { setOpen(false); } });
});