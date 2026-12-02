@extends('layouts.admin')
@section('title', $faq->exists ? 'Modifier la question' : 'Nouvelle question')
@section('content')
<h1>{{ $faq->exists ? 'Modifier la question' : 'Nouvelle question' }}</h1>
<form class="card form" method="POST" action="{{ $faq->exists ? route('admin.faqs.update', $faq) : route('admin.faqs.store') }}">
@csrf
@if ($faq->exists) @method('PUT') @endif
<x-input name="question" label="Question" :value="$faq->question" class="field--wide" />
<x-input name="answer" type="textarea" :rows="5" label="Réponse" :value="$faq->answer" class="field--wide" />
<x-input name="sort_order" type="number" label="Ordre d'affichage" :value="$faq->sort_order" :required="false" />
<label class="check"><input type="checkbox" name="is_visible" value="1" @checked(old('is_visible', $faq->is_visible))> Visible sur le site</label>
<div class="field--wide"><button class="btn btn--primary" type="submit">Enregistrer</button> <a class="btn" href="{{ route('admin.faqs.index') }}">Annuler</a></div>
</form>
@endsection
