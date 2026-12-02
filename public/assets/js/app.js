// Entre nous · Dîner privé — comportements progressifs (le site reste utilisable sans JavaScript).
document.addEventListener('DOMContentLoaded', function () {
  // Sélecteur de dîner de la page Réservation : rechargement automatique au changement.
  document.querySelectorAll('select[data-autosubmit]').forEach(function (select) {
    select.addEventListener('change', function () {
      if (select.form) { select.form.submit(); }
    });
  });
});
