@extends('layouts.public')

@section('title', 'Réservation '.$reservation->reference.' – Entre nous · Dîner privé')

@section('content')
@php
    $cancelled = $reservation->isCancelled();
    $paid = $reservation->payment_status === \App\Enums\PaymentStatus::Paid;
    $mapQuery = urlencode(collect([$dinner->partner?->name, $dinner->partner?->address, $dinner->partner?->city])->filter()->implode(', '));
@endphp
<section class="thanks">
<div class="blob blob--red blob--thanks-a" aria-hidden="true"><div class="blob__shine blob__shine--d"></div></div>
<div class="blob blob--cyan blob--thanks-b" aria-hidden="true"></div>
<div class="drop drop--yellow drop--thanks" aria-hidden="true"></div>
<div class="thanks__inner">
@if ($cancelled)
<h1 class="h1-thanks">Réservation annulée</h1>
<p>Cette réservation a été annulée et la place est de nouveau disponible. Vous pouvez réserver un autre dîner à tout moment.</p>
@else
<div class="thanks__script">Merci</div>
<h1 class="h1-thanks">Votre place est réservée</h1>
<p>Un message vous est envoyé par e-mail.@unless ($paid) Réglez en ligne pour confirmer votre place.@endunless Nous avons hâte de vous recevoir à notre table.</p>
@endif
</div>
</section>

<section class="done">
<div class="done__card">
<x-form-alert />
<div class="eyebrow eyebrow--red eyebrow--wide">Votre réservation</div>
<div class="done__title">{{ $dinner->title }} <span class="script script--red">{{ $dinner->title_accent }}</span></div>
<dl class="facts">
<dt>Date</dt><dd>{{ $dinner->formattedDateTime() }}</dd>
<dt>Lieu</dt><dd>{{ $dinner->venueLine() }}</dd>
<dt>Convive</dt><dd>{{ $reservation->fullName() }}</dd>
<dt>N° de réservation</dt><dd>{{ $reservation->reference }}</dd>
<dt>{{ $paid ? 'Montant payé' : 'Montant à régler' }}</dt><dd>{{ number_format($reservation->total_fcfa, 0, ',', ' ') }} FCFA · {{ $reservation->payment_method->label() }}</dd>
</dl>
@unless ($cancelled || $paid)
<form class="done__actions" method="POST" action="{{ route('reservations.pay', [$reservation->reference, $reservation->access_token]) }}">
@csrf
<button type="submit" class="btn btn--red btn--sm2">Payer maintenant</button>
</form>
<p class="done__cancel-note">Paiement sécurisé par FedaPay : MTN Mobile Money, Moov Money ou carte bancaire. Votre place est confirmée dès réception du paiement.</p>
@endunless
@unless ($cancelled)
@if (config('services.webpush.public_key'))
<div class="done__push">
<button type="button" class="btn btn--outline btn--sm3" data-push-subscribe data-vapid-key="{{ config('services.webpush.public_key') }}" data-push-url="{{ route('reservations.push', [$reservation->reference, $reservation->access_token]) }}" data-sw-url="{{ asset('sw.js') }}" data-csrf="{{ csrf_token() }}">Activer les notifications</button>
<p class="done__cancel-note" data-push-status></p>
</div>
<script src="{{ asset('assets/js/push.js') }}" defer></script>
@endif
<div class="done__actions">
@if ($paid)<a class="btn btn--red btn--sm2" href="{{ route('reservations.pass', [$reservation->reference, $reservation->access_token]) }}">Voir mon pass (QR code)</a>@endif
<a class="btn btn--red btn--sm2" href="{{ route('reservations.calendar', [$reservation->reference, $reservation->access_token]) }}">Ajouter à mon agenda</a>
@if ($mapQuery !== '')<a class="btn btn--outline btn--sm3" href="https://www.google.com/maps/search/?api=1&query={{ $mapQuery }}" target="_blank" rel="noopener">Itinéraire</a>@endif
</div>
@if ($canCancel)
<form class="done__cancel" method="POST" action="{{ route('reservations.cancel', [$reservation->reference, $reservation->access_token]) }}" onsubmit="return confirm('Confirmer l\'annulation de votre réservation ?');">
@csrf
<button type="submit" class="linklike">Annuler ma réservation</button>
</form>
@else
<p class="done__cancel-note">L'annulation en ligne n'est plus possible. <a href="{{ route('contact.show') }}">Contactez-nous</a>.</p>
@endif
@endunless
</div>
<div class="done__before">
<div class="eyebrow eyebrow--navy eyebrow--wide">Avant le dîner</div>
<ol class="todo">
<li><span>1</span>Préparez la difficulté que vous souhaitez partager.</li>
<li><span>2</span>Apportez quelques cartes de visite.</li>
<li><span>3</span>Arrivez dès 19 h pour la dégustation.</li>
</ol>
</div>
<div class="done__more"><a href="{{ route('dinners.index') }}">Voir les autres dîners de la saison</a></div>
</section>
@endsection