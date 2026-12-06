@extends('layouts.public')

@section('title', 'Les dîners – Entre nous · Dîner privé')

@section('content')
<section class="page-hero">
<div class="blob blob--cyan blob--dinners-a" aria-hidden="true"><div class="blob__shine blob__shine--c"></div></div>
<div class="drop drop--yellow drop--dinners" aria-hidden="true"></div>
<div class="page-hero__inner">
<div class="eyebrow eyebrow--cyan eyebrow--wide">{{ $site['season'] }}</div>
<h1 class="display display--md">Les dîners <span class="script script--yellow">de la saison</span></h1>
<p class="lead">Un secteur par soirée, quinze places par table. Choisissez la vôtre.</p>
</div>
</section>

<section class="filters">
<div class="filters__inner">
<span class="filters__label">Secteur</span>
<a class="chip {{ $current ? '' : 'chip--on' }}" href="{{ route('dinners.index') }}" @unless($current) aria-current="true" @endunless>Tous</a>
@foreach ($sectors as $sector)
<a class="chip {{ $current?->id === $sector->id ? 'chip--on' : '' }}" href="{{ route('dinners.index', ['secteur' => $sector->slug]) }}" @if($current?->id === $sector->id) aria-current="true" @endif>{{ $sector->badgeLabel() }}</a>
@endforeach
</div>
</section>

<section class="list">
<div class="list__grid">
@forelse ($dinners as $dinner)
<article class="dcard">
<div class="dcard__head">
<div>
<div class="eyebrow eyebrow--cyan eyebrow--md">{{ $dinner->sector->badgeLabel() }}</div>
<div class="dcard__title">{{ $dinner->title }} <span class="script script--yellow">{{ $dinner->title_accent }}</span></div>
</div>
@if ($dinner->isFull())
<span class="badge badge--white">Complet</span>
@else
<span class="badge badge--red">{{ $dinner->seatsLeft() }} place{{ $dinner->seatsLeft() > 1 ? 's' : '' }}</span>
@endif
</div>
<div class="dcard__body">
<div class="dcard__when">{{ $dinner->formattedDateTime() }}</div>
<div>{{ $dinner->venueLine() }}</div>
<div>@if($dinner->isFull())Liste d'attente ouverte @else{{ $dinner->formattedCurrentPrice() }} FCFA @if($dinner->earlyBirdActive())<small>(early bird)</small>@endif @endif</div>
</div>
<div class="dcard__foot">
@if ($dinner->isFull())
<a class="btn btn--outline btn--sm" href="{{ route('contact.show', ['subject' => 'waiting_list', 'dinner' => $dinner->slug]) }}">Liste d'attente</a>
@else
<a class="btn btn--red btn--sm" href="{{ route('dinners.show', $dinner) }}">Voir le dîner</a>
@endif
</div>
</article>
@empty
<p class="list__empty">Aucun dîner n'est programmé pour ce secteur pour le moment. <a href="{{ route('contact.show', ['subject' => 'sector_proposal']) }}">Dites-nous ce qui vous intéresse.</a></p>
@endforelse
</div>

<div class="calendar" aria-labelledby="calendrier">
<div class="eyebrow eyebrow--red eyebrow--wide">{{ $site['season'] }}</div>
<h2 class="h2 h2--sm" id="calendrier">Le calendrier <span class="script script--red">des éditions</span></h2>
<ol class="calendar__list">
@foreach ($calendar as $edition)
<li class="calendar__item">
<div class="calendar__month">{{ $edition['month'] }}</div>
<div class="calendar__what"><strong>{{ $edition['label'] }}</strong><span>{{ $edition['day'] ? $edition['day'].' · 19 h 30' : 'Date communiquée prochainement' }}</span></div>
@if ($edition['dinner'])<a class="btn btn--red btn--sm" href="{{ route('dinners.show', $edition['dinner']) }}">Réserver</a>@else<span class="calendar__soon">Bientôt</span>@endif
</li>
@endforeach
</ol>
</div>

<div class="rule rule--list" aria-hidden="true"><span></span><i></i><span></span></div>
<div class="list__more">
<h2 class="h2 h2--sm">Votre secteur n'est pas encore à table ?</h2>
<p>Dites-le-nous : nous ouvrons une édition dès qu'une table se forme.</p>
<a class="btn btn--outline btn--mt" href="{{ route('contact.show', ['subject' => 'sector_proposal']) }}">Proposer un secteur</a>
</div>
</section>
@endsection