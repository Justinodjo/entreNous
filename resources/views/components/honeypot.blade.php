{{-- Anti-spam : champ piège invisible + horodatage chiffré (voir App\Http\Middleware\Honeypot). --}}
<div class="hp" aria-hidden="true"><label>Ne pas remplir<input type="text" name="website_url" tabindex="-1" autocomplete="off"></label></div>
<input type="hidden" name="_t" value="{{ \Illuminate\Support\Facades\Crypt::encryptString((string) now()->timestamp) }}">
