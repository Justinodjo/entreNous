@extends('layouts.public')

@section('title', 'Partager votre témoignage – Entre nous · Dîner privé')

@section('content')
<section class="pform">
<h2 class="h2 h2--center">Votre <span class="script script--red">témoignage</span></h2>
<p class="pform__lead">Vous avez dîné avec nous ? Dites-nous en quelques lignes ce que vous en retenez. Il sera publié après relecture.</p>
<x-form-alert />
<form class="pform__form" method="POST" action="{{ route('testimonials.store') }}" novalidate>
@csrf
<x-honeypot />
<x-input name="author_name" label="Prénom et initiale du nom (ex. Awa K.)" />
<x-input name="author_role" label="Fonction" />
<label class="field field--wide">Secteur du dîner
<select name="sector_id" class="input input--select">
<option value="">Je préfère ne pas le préciser</option>
@foreach ($sectors as $sector)
<option value="{{ $sector->id }}" @selected((string) old('sector_id') === (string) $sector->id)>{{ $sector->badgeLabel() }}</option>
@endforeach
</select>
@error('sector_id')<span class="field__error" role="alert">{{ $message }}</span>@enderror
</label>
<x-input name="quote" type="textarea" :rows="5" label="Votre témoignage" hint="Entre 20 et 600 caractères." class="field--wide" />
<button type="submit" class="btn btn--red btn--button btn--center">Envoyer</button>
</form>
</section>
@endsection
