@extends('layouts.public')

@section('title', 'Entre nous · Dîner privé – Accueil')
@section('footer-full', '1')

@section('content')
{{-- HERO --}}
<section id="accueil" class="hero">
<div class="blob blob--red blob--hero-a" aria-hidden="true"><div class="blob__shine blob__shine--a"></div></div>
<div class="blob blob--cyan blob--hero-b" aria-hidden="true"><div class="blob__shine blob__shine--b"></div></div>
<div class="drop drop--yellow drop--hero-a" aria-hidden="true"></div>
<div class="drop drop--green drop--hero-b" aria-hidden="true"></div>
<div class="hero__inner">
<div class="hero__text">
<div class="hero__tags">
<span class="pill pill--red">{{ $next?->capacity ?? config('entrenous.default_capacity') }} places</span>
<span class="eyebrow eyebrow--cyan eyebrow--wide">Dîner privé</span>
</div>
<h1 class="display">Réunir à la <span class="script script--yellow script--lg">même</span> table</h1>
<p class="lead">Un dîner privé qui rassemble des professionnels d'un même secteur autour d'une table unique. On y échange, on y déguste, et l'on repart avec des solutions concrètes.</p>
<div class="hero__actions">
<a class="btn btn--red btn--lg" href="{{ route('reservations.create') }}">Réserver ma place</a>
<a class="btn btn--ghost" href="#concept">Découvrir le concept</a>
</div>
</div>
<div class="hero__media">
<img src="{{ asset('assets/img/ambiance-verres.jpg') }}" alt="Verres sur une table dressée, lumière tamisée">
<div class="hero__caption"><div class="hero__caption-text">Ce soir, on se dit <span class="script script--yellow">tout.</span></div></div>
</div>
</div>
</section>

{{-- CONCEPT / VALEURS --}}
<section id="concept" class="concept">
<div class="concept__intro">
<div class="eyebrow eyebrow--red eyebrow--wide">Le concept</div>
<h2 class="h2">Un secteur, une table, des solutions.</h2>
<p class="body-lg">Chaque édition réunit une quinzaine de pairs d'un même métier, un chef et un hôte. Ce qui se dit à table reste <em class="serif">entre nous</em> : c'est la promesse de confiance du format.</p>
</div>
<div class="values">
<div class="value"><span class="value__dot" style="background: #E5262D" aria-hidden="true"></span><h3>Confiance</h3><p>Un cercle restreint et choisi, où l'on parle librement.</p></div>
<div class="value"><span class="value__dot" style="background: #14C3DC" aria-hidden="true"></span><h3>Partage</h3><p>Chacun apporte son expérience et repart enrichi de celle des autres.</p></div>
<div class="value"><span class="value__dot" style="background: #F7D33A" aria-hidden="true"></span><h3>Convivialité</h3><p>La dégustation et le repas créent le lien avant les affaires.</p></div>
<div class="value"><span class="value__dot" style="background: #2D5BE6" aria-hidden="true"></span><h3>Solutions</h3><p>Chaque dîner vise des réponses concrètes à des difficultés réelles.</p></div>
</div>
</section>

<div class="rule" aria-hidden="true"><span></span><i></i><span></span></div>

{{-- PROCHAIN DÎNER --}}
<section id="prochain" class="next">
<div class="next__card">
<div class="blob blob--pink blob--next" aria-hidden="true"></div>
@if ($next)
<div class="eyebrow eyebrow--cyan eyebrow--wide">Prochain dîner · {{ $next->sector->badgeLabel() }}</div>
<h2 class="h2 h2--card">{{ $next->title }} <span class="script script--yellow">{{ $next->title_accent }}</span></h2>
<div class="next__when">{{ $next->formattedDateTime() }}</div>
<div class="next__where">{{ $next->venueLine() }}</div>
<div class="next__price">
<span class="next__line"></span>
<span class="next__figures">@if($next->isFull())<span class="gold">Complet</span>@else<span class="gold">{{ $next->seatsLeft() }}</span> place{{ $next->seatsLeft() > 1 ? 's' : '' }} · <span class="gold">{{ $next->formattedCurrentPrice() }}</span> FCFA @endif</span>
<span class="next__line"></span>
</div>
@if($next->isFull())
<a class="btn btn--red btn--next" href="{{ route('contact.show', ['subject' => 'waiting_list', 'dinner' => $next->slug]) }}">Liste d'attente</a>
@else
<a class="btn btn--red btn--next" href="{{ route('reservations.create', ['dinner' => $next->slug]) }}">Réserver ma place</a>
@endif
@else
<div class="eyebrow eyebrow--cyan eyebrow--wide">Prochain dîner</div>
<h2 class="h2 h2--card">Bientôt à <span class="script script--yellow">table</span></h2>
<div class="next__where">Les dates de la prochaine édition seront annoncées très prochainement.</div>
<a class="btn btn--red btn--next" href="#reserver">Être prévenu</a>
@endif
</div>
<div class="next__program">
<div class="eyebrow eyebrow--red eyebrow--wide">Le déroulé</div>
<h3 class="h3">Une soirée, une table, <span class="script script--red">vos défis</span></h3>
<dl class="steps steps--home">
@foreach (($next?->program ?: config('entrenous.default_program')) as $step)
<dt>{{ $step['time'] }}</dt><dd>{{ $step['label'] }}</dd>
@endforeach
</dl>
</div>
</section>

{{-- SECTEURS --}}
<section id="secteurs" class="sectors">
<div class="sectors__inner">
<div class="sectors__head">
<div class="sectors__title">
<div class="eyebrow eyebrow--red eyebrow--wide">Les secteurs</div>
<h2 class="h2">Une édition par métier</h2>
</div>
<p class="sectors__text">Choisissez votre table. Vous dînez avec des pairs qui vivent les mêmes défis que vous.</p>
</div>
<div class="sectors__grid">
@foreach ($sectors as $sector)
<a class="sector-card" href="{{ route('dinners.index', ['secteur' => $sector->slug]) }}">@include('partials.sector-icon', ['icon' => $sector->icon]){{ $sector->name }}</a>
@endforeach
</div>
</div>
</section>

{{-- BANDEAU PHOTO --}}
<section class="banner" aria-label="Ambiance">
<img class="banner__img" src="{{ asset('assets/img/ambiance-verres.jpg') }}" alt="">
<div class="blob blob--red blob--banner" aria-hidden="true"></div>
<div class="banner__inner">
<div class="banner__text">Ce soir,<br>on se dit <span class="script script--yellow">tout.</span></div>
<img class="banner__badge" src="{{ asset('assets/img/badge-entre-nous.png') }}" alt="Entre nous">
</div>
</section>

{{-- TÉMOIGNAGES --}}
@if ($testimonials->isNotEmpty() && \App\Models\Setting::bool('testimonials_enabled'))
<section id="temoignages" class="quotes">
<div class="eyebrow eyebrow--red eyebrow--wide eyebrow--mb">Ils étaient à table</div>
<h2 class="h2 h2--mb">Ce qu'en disent nos convives</h2>
<div class="quotes__grid">
@foreach ($testimonials as $t)
<figure class="quote"><blockquote>« {{ $t->quote }} »</blockquote><figcaption>{{ $t->author_role }}@if($t->sector) · {{ $t->sector->badgeLabel() }}@endif</figcaption></figure>
@endforeach
</div>
</section>
@endif

{{-- LETTRE --}}
<section id="reserver" class="letter">
<div class="letter__card">
<div class="blob blob--cyan blob--letter" aria-hidden="true"></div>
<div class="drop drop--yellow drop--letter" aria-hidden="true"></div>
<div class="letter__text">
<h2 class="h2 h2--letter">La lettre <span class="script script--yellow">entre nous</span></h2>
<p>Recevez en priorité les dates des prochains dîners de votre secteur.</p>
</div>
<form class="letter__form" method="POST" action="{{ route('newsletter.store') }}">
@csrf
<x-honeypot />
<label for="email" class="sr-only">Votre adresse e-mail</label>
<input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="Votre adresse e-mail" required class="letter__input">
<button type="submit" class="btn btn--red btn--button">Je m'inscris</button>
@if (session('newsletter_status'))<p class="letter__msg" role="status">{{ session('newsletter_status') }}</p>@endif
@error('email')<p class="letter__msg letter__msg--error" role="alert">{{ $message }}</p>@enderror
@if ($errors->has('form'))<p class="letter__msg letter__msg--error" role="alert">{{ $errors->first('form') }}</p>@endif
</form>
</div>
</section>
@endsection