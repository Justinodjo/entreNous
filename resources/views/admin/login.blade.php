<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Connexion · Administration Entre nous</title>
<link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
</head>
<body class="admin">
<div class="login">
<div class="card">
<h1>Administration</h1>
<form method="POST" action="{{ route('admin.login.store') }}" class="form" style="grid-template-columns:1fr">
@csrf
<x-input name="email" type="email" label="E-mail" autocomplete="username" />
<x-input name="password" type="password" label="Mot de passe" autocomplete="current-password" />
<label class="check"><input type="checkbox" name="remember" value="1"> Rester connecté</label>
<button class="btn btn--primary" type="submit">Se connecter</button>
</form>
</div>
</div>
</body>
</html>
