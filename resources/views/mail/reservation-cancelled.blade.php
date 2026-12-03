@extends('mail.layout')
@section('content')
<h1 style="color: #0E1260; font-size: 22px">Réservation annulée</h1>
<p>Bonjour {{ $reservation->first_name }},</p>
<p>Votre réservation <strong>{{ $reservation->reference }}</strong> pour le dîner {{ $reservation->dinner->title }} {{ $reservation->dinner->title_accent }} du {{ $reservation->dinner->formattedDateTime() }} a été annulée et la place libérée.</p>
@if ($reservation->payment_status === \App\Enums\PaymentStatus::Paid)
<p>Votre paiement ayant été reçu, notre équipe vous contacte pour organiser le remboursement.</p>
@endif
<p>Vous pouvez réserver un autre dîner à tout moment sur notre site.</p>
@endsection