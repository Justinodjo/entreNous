@extends('layouts.public')

@section('title', 'Réserver votre place – Entre nous · Dîner privé')

@section('content')
<section class="rsv-head">
<h1 class="h1-rsv">Réserver votre <span class="script script--red">place</span></h1>
<ol class="steps-bar" aria-label="Étapes de la réservation">
<li class="steps-bar__item steps-bar__item--on" aria-current="step"><span>1</span>Vos informations</li>
<li class="steps-bar__item"><span>2</span>Paiement</li>
<li class="steps-bar__item"><span>3</span>Confirmation</li>
</ol>
</section>

@if (! $dinner)
<section class="rsv-empty">
<h2 class="h2 h2--sm">Aucun dîner n'est ouvert à la réservation pour le moment.</h2>
<p>Laissez-nous votre adresse : nous vous prévenons dès l'ouverture de la prochaine édition.</p>
<a class="btn btn--red btn--mt" href="{{ route('contact.show') }}">Nous écrire</a>
</section>
@else
<section class="rsv">
<form class="rsv__form" method="POST" action="{{ route('reservations.store') }}" novalidate>
@csrf
<x-honeypot />
<input type="hidden" name="dinner" value="{{ $dinner->slug }}">
<x-form-alert />
@error('dinner')<div class="notice notice--error" role="alert">{{ $message }}</div>@enderror

<fieldset class="panel">
<legend class="panel__title">Vous</legend>
<div class="grid2">
<x-input name="first_name" label="Prénom" autocomplete="given-name" />
<x-input name="last_name" label="Nom" autocomplete="family-name" />
<x-input name="job_title" label="Fonction" autocomplete="organization-title" />
<x-input name="company" label="Entreprise ou structure" autocomplete="organization" />
<x-input name="phone" label="Téléphone (WhatsApp)" type="tel" placeholder="+229" autocomplete="tel" />
<x-input name="email" label="E-mail" type="email" autocomplete="email" />
</div>
</fieldset>

<fieldset class="panel">
<legend class="panel__title">À table</legend>
<x-input name="challenge" type="textarea" :rows="4" label="Quelle difficulté souhaitez-vous partager lors du tour de table ?" hint="Quelques lignes suffisent. Elles restent entre nous." />
<x-input name="dietary_notes" label="Allergies ou régime alimentaire" placeholder="Facultatif" :required="false" />
</fieldset>

<fieldset class="panel panel--pay">
<legend class="panel__title">Paiement</legend>
@foreach (\App\Enums\PaymentMethod::cases() as $method)
<label class="pay"><input type="radio" name="payment_method" value="{{ $method->value }}" @checked(old('payment_method', 'mtn_momo') === $method->value)>{{ $method->label() }}</label>
@endforeach
@error('payment_method')<span class="field__error" role="alert">{{ $message }}</span>@enderror
<div class="pay-note">
<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#0E1260" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="11" width="16" height="10" rx="2"></rect><path d="M8 11V7a4 4 0 0 1 8 0v4"></path></svg>
Votre place est retenue dès la réservation. Vous réglez ensuite en ligne (MTN MoMo, Moov Money ou carte) depuis votre page de réservation.
</div>
</fieldset>

<label class="consent"><input type="checkbox" name="confidentiality" value="1" @checked(old('confidentiality'))>Je m'engage à respecter la confidentialité des échanges : ce qui se dit à table reste entre nous.</label>
@error('confidentiality')<span class="field__error" role="alert">{{ $message }}</span>@enderror

<label class="consent"><input type="checkbox" name="contact_consent" value="1" @checked(old('contact_consent'))>J'accepte de recevoir par SMS et WhatsApp la confirmation et le rappel de ma réservation (facultatif).</label>

<button type="submit" class="btn btn--red btn--submit">Confirmer ma réservation</button>
</form>

<aside class="recap">
<div class="eyebrow eyebrow--cyan eyebrow--wide">Votre dîner</div>
@if ($bookable->count() > 1)
<form method="GET" action="{{ route('reservations.create') }}" class="recap__switch">
<label class="sr-only" for="dinner-switch">Choisir un dîner</label>
<select id="dinner-switch" name="dinner" class="recap__select" data-autosubmit>
@foreach ($bookable as $option)
<option value="{{ $option->slug }}" @selected($option->id === $dinner->id)>{{ $option->title }} {{ $option->title_accent }} · {{ $option->formattedShortDate() }}</option>
@endforeach
</select>
<noscript><button type="submit" class="btn btn--white btn--sm">Changer</button></noscript>
</form>
@endif
<div class="recap__title">{{ $dinner->title }} <span class="script script--yellow">{{ $dinner->title_accent }}</span></div>
<div class="recap__facts">
<div>{{ $dinner->formattedDateTime() }}</div>
<div>{{ $dinner->venueLine() }}</div>
</div>
<div class="recap__rule" aria-hidden="true"><span></span><i></i><span></span></div>
<div class="recap__row"><span>1 place</span><span>{{ $dinner->formattedCurrentPrice() }} FCFA</span></div>
@if ($dinner->earlyBirdNote())<div class="recap__row recap__row--muted"><span>{{ $dinner->earlyBirdNote() }}</span></div>@endif
<div class="recap__row recap__row--muted"><span>Frais de service</span><span>{{ number_format($site['service_fee'], 0, ',', ' ') }} FCFA</span></div>
<div class="recap__total"><span>Total</span><span class="gold">{{ number_format($dinner->currentPrice() + $site['service_fee'], 0, ',', ' ') }} FCFA</span></div>
<div class="recap__cancel">Annulation gratuite jusqu'à {{ $site['cancellation_days'] }} jour{{ $site['cancellation_days'] > 1 ? 's' : '' }} avant le dîner.</div>
</aside>
</section>
@endif
@endsection