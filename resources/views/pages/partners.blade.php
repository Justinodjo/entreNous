@extends('layouts.public')

@section('title', 'Restaurants et partenaires – Entre nous · Dîner privé')

@section('content')
<section class="warm">
<img class="warm__img" src="{{ asset('assets/img/ambiance-verres.jpg') }}" alt="">
<div class="blob blob--red blob--warm" aria-hidden="true"></div>
<div class="warm__inner">
<div class="eyebrow eyebrow--yellow eyebrow--wide">Restaurants hôtes &amp; partenaires</div>
<h1 class="display display--md display--narrow">Recevez la table <span class="script script--yellow">des décideurs</span></h1>
<p class="lead lead--warm">Chaque édition se tient chez un restaurant hôte et s'appuie sur des partenaires choisis. Rejoignez l'aventure.</p>
</div>
</section>

<section class="offers">
<div class="offer">
<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#0E1260" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 3v8M5 3v5a2 2 0 0 0 4 0V3M7 11v10M17 21V3c-2 1-3 4-3 7h3"></path></svg>
<h2 class="h2 h2--offer">Devenir restaurant hôte</h2>
<ul class="ticks ticks--red">
<li>Une table privatisée de 12 convives qualifiés</li>
<li>Votre chef et votre carte mis en avant sur nos supports</li>
<li>Une visibilité auprès de chaque secteur de la saison</li>
</ul>
<a class="btn btn--red btn--sm" href="#formulaire">Accueillir un dîner</a>
</div>
<div class="offer offer--dark">
<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s-7-4.5-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 11c0 5.5-7 10-7 10z"></path></svg>
<h2 class="h2 h2--offer h2--white">Devenir partenaire</h2>
<ul class="ticks ticks--cyan">
<li>Associez votre marque à une saison ou à un secteur</li>
<li>Rencontrez des dirigeants dans un cadre de confiance</li>
<li>Votre logo sur les invitations, menus et réseaux</li>
</ul>
<a class="btn btn--white btn--sm" href="#formulaire">Recevoir le dossier</a>
</div>
</section>

@if ($partners->isNotEmpty())
<section class="trust">
<div class="trust__inner">
<div class="eyebrow eyebrow--navy eyebrow--wide">Ils nous accueillent et nous accompagnent</div>
<div class="trust__row">
@foreach ($partners as $partner)
@unless ($loop->first)<div class="trust__sep" aria-hidden="true"></div>@endunless
<div class="trust__item">
@if ($partner->logoUrl())<img src="{{ $partner->logoUrl() }}" alt="{{ $partner->name }}">@else{{ $partner->name }}@endif
</div>
@endforeach
</div>
</div>
</section>
@endif

<section id="formulaire" class="pform">
<h2 class="h2 h2--center">Parlons-en <span class="script script--red">autour d'un café</span></h2>
<p class="pform__lead">Nous vous recontactons sous 48 heures.</p>
<x-form-alert />
<form class="pform__form" method="POST" action="{{ route('partners.store') }}" novalidate>
@csrf
<x-honeypot />
<x-input name="name" label="Nom et prénom" autocomplete="name" />
<x-input name="company" label="Établissement ou entreprise" autocomplete="organization" />
<x-input name="phone" label="Téléphone" type="tel" placeholder="+229" autocomplete="tel" />
<label class="field">Vous souhaitez
<select name="subject" class="input input--select">
@foreach (\App\Enums\ContactSubject::forPartners() as $subject)
<option value="{{ $subject->value }}" @selected(old('subject', 'host_restaurant') === $subject->value)>{{ $subject->label() }}</option>
@endforeach
</select>
@error('subject')<span class="field__error" role="alert">{{ $message }}</span>@enderror
</label>
<x-input name="message" type="textarea" :rows="4" label="Message" :required="false" class="field--wide" />
<button type="submit" class="btn btn--red btn--button btn--center">Envoyer</button>
</form>
</section>
@endsection
