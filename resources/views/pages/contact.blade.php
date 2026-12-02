@extends('layouts.public')

@section('title', 'Contact et FAQ – Entre nous · Dîner privé')

@section('content')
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
