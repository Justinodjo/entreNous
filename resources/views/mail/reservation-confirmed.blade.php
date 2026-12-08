@extends('mail.layout')
@section('content')
<h1 style="color: #0E1260; font-size: 22px">Paiement reçu, votre place est confirmée</h1>
<p>Bonjour {{ $reservation->first_name }},</p>
<p>Nous avons bien reçu votre paiement pour le dîner <strong>{{ $reservation->dinner->title }} {{ $reservation->dinner->title_accent }}</strong>.</p>
<ul>
<li>Date : {{ $reservation->dinner->formattedDateTime() }}</li>
<li>Lieu : {{ $reservation->dinner->venueLine() }}</li>
<li>N° de réservation : <strong>{{ $reservation->reference }}</strong></li>
<li>Montant payé : {{ number_format($reservation->total_fcfa, 0, ',', ' ') }} FCFA</li>
</ul>
<p><a href="{{ $passUrl }}" style="display: inline-block; background: #E5262D; color: #ffffff; text-decoration: none; padding: 12px 22px; border-radius: 999px; font-weight: bold">Voir mon pass (QR code) et le télécharger en PDF</a></p>
<p>Présentez ce QR code à l'accueil le soir du dîner.</p>
<p><a href="{{ $url }}" style="color: #E5262D">Voir ma réservation et l'ajouter à mon agenda</a></p>
@endsection