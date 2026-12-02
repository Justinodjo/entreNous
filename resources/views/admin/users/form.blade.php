@extends('layouts.admin')
@section('title', $user->exists ? 'Modifier le compte' : 'Nouveau compte')
@section('content')
<h1>{{ $user->exists ? 'Modifier le compte' : 'Nouveau compte' }}</h1>
<form class="card form" method="POST" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}">
@csrf
@if ($user->exists) @method('PUT') @endif
<x-input name="name" label="Nom" :value="$user->name" />
<x-input name="email" type="email" label="E-mail" :value="$user->email" />
<label class="field">Rôle
<select name="role" class="input">@foreach($roles as $r)<option value="{{ $r->value }}" @selected(old('role', $user->role?->value) === $r->value)>{{ $r->label() }}</option>@endforeach</select></label>
<x-input name="password" type="password" label="Mot de passe" :required="! $user->exists" autocomplete="new-password" :hint="'10 caractères minimum, avec lettres et chiffres.'.($user->exists ? ' Laisser vide pour ne pas le changer.' : '')" />
<label class="check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $user->is_active))> Compte actif</label>
<div class="field--wide"><button class="btn btn--primary" type="submit">Enregistrer</button> <a class="btn" href="{{ route('admin.users.index') }}">Annuler</a></div>
</form>
@endsection
