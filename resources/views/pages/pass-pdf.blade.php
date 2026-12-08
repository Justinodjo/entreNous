<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<title>Pass {{ $reservation->reference }}</title>
<style>
@page { margin: 0 }
body { margin: 0; font-family: "DejaVu Sans", sans-serif; color: #111111; background: #0E1260 }
.top { padding: 34px 0 26px; text-align: center; color: #ffffff }
.brand { font-family: "DejaVu Serif", serif; font-size: 34px; letter-spacing: 1px }
.sub { font-size: 10px; letter-spacing: 3px; text-transform: uppercase; color: #9fb0ff; margin-top: 6px }
.card { background: #ffffff; margin: 0 40px; padding: 30px 34px; border-radius: 14px }
h1 { font-family: "DejaVu Serif", serif; font-size: 24px; color: #0E1260; margin: 0 0 4px }
.accent { color: #E5262D; font-style: italic }
.k { font-size: 9px; letter-spacing: 2px; text-transform: uppercase; color: #777777; margin-top: 14px }
.v { font-size: 15px; font-weight: bold; margin-top: 2px }
.qr { text-align: center; margin-top: 22px; padding-top: 18px; border-top: 1px dashed #bbbbbb }
.ref { font-size: 12px; letter-spacing: 2px; margin-top: 6px; color: #0E1260; font-weight: bold }
.note { font-size: 10px; color: #555555; margin-top: 8px }
.foot { text-align: center; color: #9fb0ff; font-size: 10px; margin-top: 22px }
</style>
</head>
<body>
<div class="top"><div class="brand">ENTRE nous</div><div class="sub">Dîner privé · Pass d'entrée</div></div>
<div class="card">
<h1>{{ $dinner->title }} <span class="accent">{{ $dinner->title_accent }}</span></h1>
<div class="k">Date</div><div class="v">{{ $dinner->formattedDateTime() }}</div>
<div class="k">Lieu</div><div class="v">{{ $dinner->venueLine() }}</div>
<div class="k">Convive</div><div class="v">{{ $reservation->fullName() }}</div>
@if ($reservation->company)<div class="k">Entreprise</div><div class="v">{{ $reservation->company }}</div>@endif
<div class="qr">
{!! $qr !!}
<div class="ref">{{ $reservation->reference }}</div>
<div class="note">Présentez ce QR code à l'accueil. Pass strictement personnel : ne le partagez pas.</div>
</div>
</div>
<div class="foot">#EntreNous #DînerPrivé</div>
</body>
</html>