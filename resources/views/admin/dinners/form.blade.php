@extends('layouts.admin')
@section('title', $dinner->exists ? 'Modifier le dîner' : 'Nouveau dîner')
@section('content')
<h1>{{ $dinner->exists ? 'Modifier le dîner' : 'Nouveau dîner' }}</h1>
<form class="card form" method="POST" enctype="multipart/form-data" action="{{ $dinner->exists ? route('admin.dinners.update', $dinner) : route('admin.dinners.store') }}">
@csrf
@if ($dinner->exists) @method('PUT') @endif
<label class="field">Secteur
<select name="sector_id" class="input" required>@foreach($sectors as $s)<option value="{{ $s->id }}" @selected((int) old('sector_id', $dinner->sector_id) === $s->id)>{{ $s->name }}</option>@endforeach</select>
@error('sector_id')<span class="field__error">{{ $message }}</span>@enderror</label>
<label class="field">Restaurant hôte
<select name="partner_id" class="input"><option value="">— À confirmer —</option>@foreach($partners as $p)<option value="{{ $p->id }}" @selected((int) old('partner_id', $dinner->partner_id) === $p->id)>{{ $p->name }}@if($p->city) ({{ $p->city }})@endif</option>@endforeach</select>
@error('partner_id')<span class="field__error">{{ $message }}</span>@enderror</label>
<x-input name="title" label="Titre (ex. Les soignants)" :value="$dinner->title" />
<x-input name="title_accent" label="Mot en écriture manuscrite" :value="$dinner->title_accent" />
<x-input name="slug" label="Adresse (slug)" :value="$dinner->slug" :required="false" hint="Laisser vide pour la générer automatiquement." />
<x-input name="starts_at" type="datetime-local" label="Date et heure" :value="$dinner->starts_at?->format('Y-m-d\TH:i')" />
<x-input name="capacity" type="number" label="Capacité (places)" :value="$dinner->capacity" />
<x-input name="price_fcfa" type="number" label="Prix par convive (FCFA)" :value="$dinner->price_fcfa" />
<x-input name="early_bird_price_fcfa" type="number" label="Prix early bird (FCFA, facultatif)" :value="$dinner->early_bird_price_fcfa" :required="false" />
<x-input name="early_bird_until" type="date" label="Early bird valable jusqu'au (inclus)" :value="$dinner->early_bird_until?->format('Y-m-d')" :required="false" />
<x-input name="chef_name" label="Chef" :value="$dinner->chef_name" :required="false" />
<label class="field">Statut
<select name="status" class="input">@foreach($statuses as $s)<option value="{{ $s->value }}" @selected(old('status', $dinner->status?->value) === $s->value)>{{ $s->label() }}</option>@endforeach</select></label>
<x-input name="headline" label="Titre de la section « La soirée »" :value="$dinner->headline" :required="false" class="field--wide" />
<x-input name="intro" type="textarea" :rows="4" label="Présentation" :value="$dinner->intro" :required="false" class="field--wide" />
<x-input name="audience" type="textarea" :rows="4" label="Pour qui (un profil par ligne)" :value="$audienceText" :required="false" class="field--wide" />
<x-input name="program" type="textarea" :rows="5" label="Déroulé (une étape par ligne : « 19 h 00 | Accueil et dégustation »)" :value="$programText" :required="false" class="field--wide" hint="Vide = déroulé par défaut." />
<x-input name="recap" type="textarea" :rows="3" label="Retour sur le dîner (édition passée)" :value="$dinner->recap" :required="false" class="field--wide" />
<x-input name="attendees_count" type="number" label="Nombre de convives (édition passée)" :value="$dinner->attendees_count" :required="false" hint="Vide = nombre de réservations." />
<label class="field">Image de couverture (JPG, PNG, WebP — 4 Mo max)
<input type="file" name="cover_image" accept="image/jpeg,image/png,image/webp" class="input">
@error('cover_image')<span class="field__error">{{ $message }}</span>@enderror</label>
<div class="field--wide"><button class="btn btn--primary" type="submit">Enregistrer</button> <a class="btn" href="{{ route('admin.dinners.index') }}">Annuler</a></div>
</form>
@endsection