@extends('layouts.admin')
@section('title', $partner->exists ? 'Modifier le partenaire' : 'Nouveau partenaire')
@section('content')
<h1>{{ $partner->exists ? 'Modifier le partenaire' : 'Nouveau partenaire' }}</h1>
<form class="card form" method="POST" enctype="multipart/form-data" action="{{ $partner->exists ? route('admin.partners.update', $partner) : route('admin.partners.store') }}">
@csrf
@if ($partner->exists) @method('PUT') @endif
<x-input name="name" label="Nom" :value="$partner->name" />
<label class="field">Type
<select name="type" class="input">@foreach($types as $t)<option value="{{ $t->value }}" @selected(old('type', $partner->type?->value) === $t->value)>{{ $t->label() }}</option>@endforeach</select></label>
<x-input name="address" label="Adresse" :value="$partner->address" :required="false" />
<x-input name="city" label="Ville" :value="$partner->city" :required="false" />
<x-input name="phone" label="Téléphone" :value="$partner->phone" :required="false" />
<x-input name="email" type="email" label="E-mail" :value="$partner->email" :required="false" />
<x-input name="website" type="url" label="Site web" :value="$partner->website" :required="false" />
<x-input name="sort_order" type="number" label="Ordre d'affichage" :value="$partner->sort_order" :required="false" />
<x-input name="description" type="textarea" :rows="3" label="Description" :value="$partner->description" :required="false" class="field--wide" />
<label class="field">Logo (JPG, PNG, WebP — 2 Mo max)
<input type="file" name="logo" accept="image/jpeg,image/png,image/webp" class="input">
@error('logo')<span class="field__error">{{ $message }}</span>@enderror</label>
<label class="field">Photo de l'établissement (JPG, PNG, WebP — 4 Mo max, affichée sur la page du dîner)
<input type="file" name="photo" accept="image/jpeg,image/png,image/webp" class="input">
@error('photo')<span class="field__error">{{ $message }}</span>@enderror</label>
<label class="check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $partner->is_active))> Actif (affiché sur le site)</label>
<div class="field--wide"><button class="btn btn--primary" type="submit">Enregistrer</button> <a class="btn" href="{{ route('admin.partners.index') }}">Annuler</a></div>
</form>
@endsection