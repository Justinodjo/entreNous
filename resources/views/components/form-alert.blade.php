{{-- Messages de statut et erreur globale (clé « form ») d'un formulaire. --}}
@if (session('status'))
    <div class="notice notice--ok" role="status">{{ session('status') }}</div>
@endif
@if ($errors->has('form'))
    <div class="notice notice--error" role="alert">{{ $errors->first('form') }}</div>
@endif
