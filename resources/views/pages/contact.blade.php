@extends('layouts.public')

@section('title', 'Contact et FAQ – Entre nous · Dîner privé')

@section('content')
{{-- Le mot de la fondatrice (maquette « Contact, mot de la fondatrice et FAQ ») --}}
<section class="founder" id="mot-de-la-fondatrice">
<figure class="founder__media">
<span class="founder__blob" aria-hidden="true"></span>
<span class="founder__drop" aria-hidden="true"></span>
<img class="founder__photo" src="{{ asset('assets/img/fondatrice-kadidjath-chitou.jpg') }}" alt="Portrait de Kadidjath Chitou, fondatrice d’Entre nous · Dîner privé" width="1000" height="900" loading="lazy">
<figcaption class="founder__id"><strong>Kadidjath CHITOU</strong><span>Fondatrice, Entre nous · Dîner privé</span></figcaption>
</figure>
<div class="founder__text">
<div class="eyebrow eyebrow--red eyebrow--wide">Le mot de la fondatrice</div>
<h2 class="h2 founder__title">Les rencontres se multiplient,<br>les formats changent,<br>mais une vraie conversation reste <span class="script script--red">rare.</span></h2>
<p>En 2018, je ne cherchais pas à créer un événement de plus. Je voulais réunir quelques proches, en famille, entre amis ou entre collègues, autour d’un bon repas et d’activités ludiques. C’était un moment convivial pour décompresser le temps d’une journée.</p>
<p>De cette envie est né le Brunch en Blanc. En quatre éditions, plus de 1&nbsp;000 personnes nous ont rejoints à Cotonou pour partager nos tables, nos rires et nos idées. Cette belle aventure m’a appris une chose&nbsp;: plus la salle grandit, plus il devient difficile d’échanger vraiment.</p>
<p>Aujourd’hui, la table se resserre. Ce n’est pas pour exclure, c’est pour mieux recevoir. «&nbsp;Entre nous&nbsp;» réunit quelques professionnels d’un même secteur autour d’un dîner soigné jusque dans les moindres détails. On y prend le temps de se connaître. On y parle franchement des défis du monde professionnel. Et l’on repart avec des solutions concrètes, parfois même avec de nouveaux alliés.</p>
<p>Car l’idée d’Entre nous n’est pas de multiplier les rencontres, mais de provoquer les bonnes. Ce sont des échanges d’où peut naître une idée, une collaboration, une opportunité… ou une belle amitié.</p>
<p><em class="founder__promise">Ce qui se dit à table reste entre nous.</em> C’est la promesse que je tiens à protéger&nbsp;: la confiance, le partage et l’envie sincère d’aider l’autre à avancer.</p>
<p>Nous sommes moins nombreux, mais chaque échange compte davantage. Que vous dirigiez, entrepreniez ou exerciez, une place vous attend à notre table.</p>
</div>
</section>

<div class="rule" aria-hidden="true"><span></span><i></i><span></span></div>
<section class="contact">
<div class="contact__info">
<div class="eyebrow eyebrow--red eyebrow--wide">Contact</div>
<h1 class="h1-contact">Écrivez-nous, <span class="script script--red">simplement</span></h1>
<p class="body-lg">Une question sur un dîner, une liste d'attente, un secteur à proposer ? Nous vous répondons sous 48 heures.</p>
<div class="contact__list">
@if ($site['phone'])<div><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#0E1260" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"></path></svg>{{ $site['phone'] }}</div>@endif
@if ($site['email'])<div><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#0E1260" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"></rect><path d="M3 7l9 6 9-6"></path></svg>{{ $site['email'] }}</div>@endif
@if ($site['location'])<div><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#0E1260" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s-7-6-7-11a7 7 0 0 1 14 0c0 5-7 11-7 11z"></path><circle cx="12" cy="10" r="2.5"></circle></svg>{{ $site['location'] }}</div>@endif
</div>
</div>
<form id="formulaire-contact" class="contact__form" method="POST" action="{{ route('contact.store') }}" novalidate>
@csrf
<x-honeypot />
<x-form-alert />
<x-input name="name" label="Nom et prénom" autocomplete="name" />
<x-input name="email" label="E-mail" type="email" autocomplete="email" />
<label class="field field--wide">Objet
<select name="subject" class="input input--select">
@foreach ($subjects as $subject)
<option value="{{ $subject->value }}" @selected(old('subject', $selectedSubject->value) === $subject->value)>{{ $subject->label() }}</option>
@endforeach
</select>
@error('subject')<span class="field__error" role="alert">{{ $message }}</span>@enderror
</label>
<x-input name="message" type="textarea" :rows="5" label="Message" :value="$prefill" class="field--wide" />
<button type="submit" class="btn btn--red btn--button btn--start">Envoyer</button>
</form>
</section>

<div class="rule" aria-hidden="true"><span></span><i></i><span></span></div>

<section class="faq">
<h2 class="h2 h2--center h2--faq">Questions fréquentes</h2>
<div class="faq__list">
@foreach ($faqs as $faq)
<details class="faq__item" @if($loop->first) open @endif><summary>{{ $faq->question }}</summary><p>{{ $faq->answer }}</p></details>
@endforeach
</div>
</section>
@endsection
