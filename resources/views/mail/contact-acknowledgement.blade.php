@extends('mail.layout')
@section('content')
<h1 style="color: #0E1260; font-size: 22px">Merci pour votre message</h1>
<p>Bonjour {{ $contactMessage->name }},</p>
<p>Nous avons bien reçu votre message ({{ $contactMessage->subject->label() }}). Nous vous répondons sous 48 heures.</p>
<p style="color: #555555; border-left: 3px solid #cccccc; padding-left: 10px; white-space: pre-line">{{ $contactMessage->message }}</p>
@endsection