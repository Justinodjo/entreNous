@extends('layouts.public')

@section('title', 'Ils étaient à table – Entre nous · Dîner privé')

@section('content')
<section class="page-hero page-hero--pink">
<div class="blob blob--pink blob--tem-a" aria-hidden="true"><div class="blob__shine blob__shine--e"></div></div>
<div class="blob blob--yellow blob--tem-b" aria-hidden="true"></div>
<div class="drop drop--green drop--tem" aria-hidden="true"></div>
<div class="page-hero__inner page-hero__inner--tem">
<div class="eyebrow eyebrow--cyan eyebrow--wide">Les éditions passées</div>
<h1 class="display display--md">Ils étaient <span class="script script--yellow">à table</span></h1>
<p class="lead">Ce qui s'est dit reste entre nous. Ce que nos convives en retiennent, ils ont choisi de le partager.</p>
</div>
</section>

@if ($pastDinners->isNotEmpty())
<section class="editions">
<h2 class="h2 h2--edition">Retour sur nos dîners</h2>
<div class="editions__grid">
@php $fallbacks = ['ambiance-verres.jpg', 'table-dressee.jpg', 'grande-salle.jpg']; @endphp
@foreach ($pastDinners as $dinner)
<article class="edition">
<img src="{{ $dinner->coverUrl() ?? asset('assets/img/'.$fallbacks[$loop->index % 3]) }}" alt="Ambiance du dîner {{ $dinner->title }}">
<div class="edition__body">
<div class="eyebrow eyebrow--red eyebrow--md">{{ $dinner->sector->badgeLabel() }}</div>
<h3 class="edition__title">{{ $dinner->title }} <span class="script script--red">{{ $dinner->title_accent }}</span></h3>
<div class="edition__meta">{{ $dinner->formattedShortDate() }} · {{ $dinner->venueLine() }} · {{ $dinner->attendeesLabelCount() }} convives</div>
@if ($dinner->recap)<p>{{ $dinner->recap }}</p>@endif
</div>
</article>
@endforeach
</div>
</section>
@endif

<section class="voices">
<div class="voices__inner">
<div class="rule rule--voices" aria-hidden="true"><span></span><i></i><span></span></div>
<h2 class="h2 h2--center h2--voices">Ce qu'en disent nos convives</h2>
@if ($testimonials->isNotEmpty())
<div class="voices__grid">
@foreach ($testimonials as $t)
<figure class="voice"><blockquote>« {{ $t->quote }} »</blockquote><figcaption><strong>{{ $t->author_name }}</strong> · {{ $t->author_role }}@if($t->sector) · Dîner {{ $t->sector->badgeLabel() }}@endif</figcaption></figure>
@endforeach
</div>
@endif
<div class="voices__share"><a href="{{ route('testimonials.create') }}">Partager votre témoignage</a></div>
</div>
</section>

<section class="cta">
<div class="cta__card">
<div class="blob blob--red blob--cta" aria-hidden="true"></div>
<h2 class="h2 h2--cta">À votre tour de prendre <span class="script script--yellow">place</span></h2>
<a class="btn btn--red btn--cta" href="{{ route('dinners.index') }}">Voir les prochains dîners</a>
</div>
</section>
@endsection
