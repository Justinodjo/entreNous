@extends('layouts.public')

@section('title', 'Mon pass – Entre nous · Dîner privé')

@push('head')
<meta name="robots" content="noindex, nofollow">
@endpush

@section('content')
<section class="pass">
<div class="pass__card">
<div class="pass__head">
<div class="pass__brand">ENTRE <span class="script">nous</span></div>
<div class="pass__tag">Dîner privé · Pass d'entrée</div>
</div>
<div class="pass__body">
<h1 class="pass__title">{{ $dinner->title }} <span class="script script--red">{{ $dinner->title_accent }}</span></h1>
<dl class="pass__list">
<div class="pass__row"><dt>Date</dt><dd>{{ $dinner->formattedDateTime() }}</dd></div>
<div class="pass__row"><dt>Lieu</dt><dd>{{ $dinner->venueLine() }}</dd></div>
<div class="pass__row"><dt>Convive</dt><dd>{{ $reservation->fullName() }}</dd></div>
@if ($reservation->company)<div class="pass__row"><dt>Entreprise</dt><dd>{{ $reservation->company }}</dd></div>@endif
</dl>
<div class="pass__qr">{!! $qr !!}</div>
<div class="pass__ref">{{ $reservation->reference }}</div>
<p class="pass__note">Présentez ce QR code à l'accueil. Pass strictement personnel : ne le partagez pas.</p>
<div class="pass__actions">
<a class="btn btn--red btn--sm2" href="{{ $pdfUrl }}">Télécharger le PDF</a>
<a class="btn btn--outline btn--sm3" href="{{ $backUrl }}">Ma réservation</a>
</div>
</div>
</div>
</section>
@endsection