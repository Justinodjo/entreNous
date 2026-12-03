<!doctype html>
<html lang="fr">
<body style="font-family: Arial, sans-serif; color: #111111; line-height: 1.5">
<h1 style="color: #0E1260; font-size: 22px">Votre place est réservée</h1>
<p>Bonjour {{ $reservation->first_name }},</p>
<p>Nous avons bien enregistré votre réservation pour le dîner <strong>{{ $reservation->dinner->title }} {{ $reservation->dinner->title_accent }}</strong>.</p>
<ul>
<li>Date : {{ $reservation->dinner->formattedDateTime() }}</li>
<li>Lieu : {{ $reservation->dinner->venueLine() }}</li>
<li>N° de réservation : <strong>{{ $reservation->reference }}</strong></li>
<li>Montant à régler : {{ number_format($reservation->total_fcfa, 0, ',', ' ') }} FCFA ({{ $reservation->payment_method->label() }})</li>
</ul>
<p>Votre place est retenue. Pour la confirmer, réglez en ligne (MTN MoMo, Moov Money ou carte) depuis votre page de réservation : elle sera confirmée dès réception du paiement.</p>
<p><a href="{{ $url }}" style="color: #E5262D">Payer, consulter ou annuler ma réservation</a></p>
<p>À très vite,<br>L'équipe Entre nous · Dîner privé</p>
</body>
</html>