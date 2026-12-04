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


// Tableaux : chaque cellule reçoit le libellé de sa colonne (cartes sur mobile, voir admin.css).
document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('.table-wrap table').forEach(function (table) {
    var firstTh = table.querySelector('th');
    if (!firstTh) { return; }
    var headRow = firstTh.parentElement;
    headRow.classList.add('row-head');
    var heads = Array.prototype.map.call(headRow.children, function (th) { return th.textContent.trim(); });
    table.querySelectorAll('tr').forEach(function (row) {
      if (row === headRow) { return; }
      Array.prototype.forEach.call(row.children, function (cell, i) {
        if (cell.tagName !== 'TD') { return; }
        if (cell.hasAttribute('colspan')) { cell.classList.add('cell-empty'); return; }
        if (heads[i]) { cell.setAttribute('data-label', heads[i]); } else { cell.classList.add('cell-actions'); }
      });
    });
  });
});