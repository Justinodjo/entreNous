@extends('layouts.admin')
@section('title', 'Message')
@section('content')
<div class="bar"><h1>Message de {{ $message->name }}</h1><a class="btn" href="{{ route('admin.messages.index') }}">← Retour</a></div>
<div class="card">
<dl class="dl">
<dt>Reçu le</dt><dd>{{ $message->created_at->format('d/m/Y H:i') }}</dd>
<dt>Origine</dt><dd>{{ $message->source->label() }}</dd>
<dt>Objet</dt><dd>{{ $message->subject->label() }}</dd>
<dt>E-mail</dt><dd>{{ $message->email ?: '—' }}</dd>
<dt>Téléphone</dt><dd>{{ $message->phone ?: '—' }}</dd>
<dt>Structure</dt><dd>{{ $message->company ?: '—' }}</dd>
</dl>
<p class="pre">{{ $message->message ?: '(Aucun message)' }}</p>
</div>
@if ($message->replied_at)
<div class="card"><strong>Réponse envoyée le {{ $message->replied_at->format('d/m/Y H:i') }}</strong><p class="pre">{{ $message->reply_body }}</p></div>
@endif
@if ($message->email)
<form class="card form" method="POST" action="{{ route('admin.messages.reply', $message) }}">
@csrf
<label class="field field--wide">Répondre à {{ $message->email }}
<textarea name="reply_body" class="input" rows="6" required minlength="5" maxlength="5000">{{ old('reply_body') }}</textarea></label>
@error('reply_body')<p class="field__error" role="alert">{{ $message }}</p>@enderror
<div class="field--wide"><button class="btn btn--primary" type="submit">Envoyer la réponse par e-mail</button></div>
</form>
@endif
<form class="card form" method="POST" action="{{ route('admin.messages.update', $message) }}">
@csrf @method('PUT')
<label class="field">Statut
<select name="status" class="input">@foreach($statuses as $s)<option value="{{ $s->value }}" @selected($message->status === $s)>{{ $s->label() }}</option>@endforeach</select></label>
<div class="field--wide"><button class="btn btn--primary" type="submit">Enregistrer</button></div>
</form>
<form method="POST" action="{{ route('admin.messages.destroy', $message) }}" onsubmit="return confirm('Supprimer ce message ?')">@csrf @method('DELETE')<button class="btn btn--danger">Supprimer</button></form>
@endsection