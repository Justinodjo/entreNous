@extends('layouts.public')

@section('title', $dinner->title.' '.$dinner->title_accent.' – Entre nous · Dîner privé')

@section('content')
@php
    $program = $dinner->program ?: config('entrenous.default_program');
    $left = $dinner->seatsLeft();
@endphp
{{-- AFFICHE --}}
<section class="poster">
<img class="poster__img" src="{{ $dinner->coverUrl() ?? asset('assets/img/ambiance-verres.jpg') }}" alt="">
<div class="blob blob--red blob--poster-a" aria-hidden="true"></div>
<div class="blob blob--cyan blob--poster-b" aria-hidden="true"></div>
<div class="poster__inner">
<a class="poster__back" href="{{ route('dinners.index') }}">← Tous les dîners</a>
<div class="poster__script">Vous invite à son</div>
<h1 class="display display--poster">{{ $dinner->title }} <span class="script script--yellow">{{ $dinner->title_accent }}</span></h1>
<div class="ticket">
<div class="ticket__when">{{ $dinner->formattedDateTime() }}</div>
<div class="ticket__where">{{ $dinner->venueLine() }}</div>
</div>
<div class="poster__tags">Conversations · Rencontres · Solutions</div>
</div>
</section>

{{-- CONTENU + CARTE DE RÉSERVATION --}}
<section class="detail">
<div class="detail__main">
<div class="detail__block">
<div class="eyebrow eyebrow--red eyebrow--wide">La soirée</div>
@if ($dinner->headline)<h2 class="h2 h2--detail">{{ $dinner->headline }}</h2>@endif
@if ($dinner->intro)<p class="body-lg">{{ $dinner->intro }}</p>@endif
</div>

@if (!empty($dinner->audience))
<div class="detail__block detail__block--gap">
<div class="eyebrow eyebrow--red eyebrow--wide">Pour qui</div>
<ul class="audience">
@foreach ($dinner->audience as $who)<li>{{ $who }}</li>@endforeach
</ul>
</div>
@endif

<div class="detail__block detail__block--gap">
<div class="eyebrow eyebrow--red eyebrow--wide">Le déroulé</div>
<dl class="steps steps--detail">
@foreach ($program as $step)<dt>{{ $step['time'] }}</dt><dd>{{ $step['label'] }}</dd>@endforeach
</dl>
</div>

@if ($dinner->partner)
<div class="host">
@if ($dinner->partner->photoUrl())
<div class="host__photo host__photo--cover"><img src="{{ $dinner->partner->photoUrl() }}" alt="Photo de {{ $dinner->partner->name }}"></div>
@elseif ($dinner->partner->logoUrl())
<div class="host__photo host__photo--logo"><img src="{{ $dinner->partner->logoUrl() }}" alt="Logo de {{ $dinner->partner->name }}"></div>
@else
<div class="host__photo" role="img" aria-label="Emplacement photo du restaurant hôte"></div>
@endif
<div class="host__text">
<div class="eyebrow eyebrow--red eyebrow--wide">Le restaurant hôte</div>
<div class="host__name">{{ $dinner->partner->name }}</div>
@if ($dinner->partner->address || $dinner->partner->city)<div class="host__line">{{ collect([$dinner->partner->address, $dinner->partner->city])->filter()->implode(', ') }}</div>@endif
@if ($dinner->chef_name)<div class="host__line">Menu imaginé par {{ $dinner->chef_name }}</div>@endif
</div>
</div>
@endif
</div>

<aside class="booking">
<div class="blob blob--pink blob--booking" aria-hidden="true"></div>
@if (! $dinner->isUpcoming())
<span class="badge badge--red badge--lg">Dîner passé</span>
@elseif ($dinner->isFull())
<span class="badge badge--red badge--lg">Complet</span>
@else
<span class="badge badge--red badge--lg">Plus que {{ $left }} place{{ $left > 1 ? 's' : '' }}</span>
@endif
<div class="booking__price"><span class="gold">{{ $dinner->formattedCurrentPrice() }}</span> FCFA</div>
@if ($dinner->earlyBirdNote())<div class="booking__early">{{ $dinner->earlyBirdNote() }}</div>@endif
<div class="booking__note">par convive · dîner, dégustation et boissons</div>
<div class="booking__rule"></div>
<div class="booking__facts">
<div>{{ $dinner->formattedDateTime() }}</div>
<div>{{ $dinner->venueLine() }}</div>
<div>Table de {{ $dinner->capacity }} convives</div>
</div>
@if ($dinner->isBookable())
<a class="btn btn--red btn--block" href="{{ route('reservations.create', ['dinner' => $dinner->slug]) }}">Réserver ma place</a>
@elseif ($dinner->isUpcoming())
<a class="btn btn--white btn--block" href="{{ route('contact.show', ['subject' => 'waiting_list', 'dinner' => $dinner->slug]) }}">Liste d'attente</a>
@endif
<div class="booking__pay">Paiement Mobile Money ou carte bancaire</div>
</aside>
</section>
@endsection