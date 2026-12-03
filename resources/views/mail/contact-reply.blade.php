@extends('mail.layout')
@section('content')
<p>Bonjour {{ $contactMessage->name }},</p>
<div>{!! nl2br(e($body)) !!}</div>
<hr style="border: none; border-top: 1px solid #dddddd; margin: 20px 0">
<p style="color: #777777; font-size: 13px">Votre message du {{ $contactMessage->created_at->format('d/m/Y') }} :</p>
<p style="color: #777777; font-size: 13px; white-space: pre-line">{{ $contactMessage->message }}</p>
@endsection