<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Throwable;

/** Diagnostic du paiement FedaPay : n'affiche jamais la clé en entier. */
class CheckFedaPay extends Command
{
    protected $signature = 'fedapay:check';

    protected $description = 'Vérifie la configuration FedaPay (clé, bibliothèque, connexion à l\'API, création d\'une transaction de test).';

    public function handle(): int
    {
        $key = (string) config('services.fedapay.secret_key');
        $env = (string) config('services.fedapay.environment', 'sandbox');

        $this->line('Environnement : '.$env);
        $this->line('Clé secrète   : '.($key === '' ? 'ABSENTE (ligne FEDAPAY_SECRET_KEY vide ou manquante)' : substr($key, 0, 11).'… ('.strlen($key).' caractères)'));

        if ($key !== '' && ! str_starts_with($key, 'sk_')) {
            $this->warn('La clé doit commencer par « sk_ » (clé SECRÈTE). Une clé « pk_ » est la clé publique.');
        }
        if ($key !== '' && $env === 'sandbox' && ! str_starts_with($key, 'sk_sandbox_')) {
            $this->warn('Environnement « sandbox » mais la clé ne commence pas par « sk_sandbox_ ».');
        }
        if ($key !== '' && $key !== trim($key, " \t\n\r\0\x0B\"'")) {
            $this->warn('La clé contient des espaces ou des guillemets en trop : retirez-les dans .env.');
        }

        $sdk = class_exists(\FedaPay\Transaction::class);
        $this->line('Bibliothèque  : '.($sdk ? 'installée' : 'ABSENTE → lancez : composer require fedapay/fedapay-php'));

        $base = $env === 'live' ? 'https://api.fedapay.com/v1' : 'https://sandbox-api.fedapay.com/v1';

        try {
            $response = Http::withToken($key)->acceptJson()->timeout(15)->get($base.'/transactions', ['per_page' => 1]);
            $this->line('API FedaPay   : HTTP '.$response->status().($response->successful() ? ' (clé acceptée)' : ''));

            if (! $response->successful()) {
                $this->line('Réponse       : '.mb_substr($response->body(), 0, 200));
            }
        } catch (Throwable $e) {
            $this->error('Connexion impossible : '.$e->getMessage());
        }

        if ($sdk && $key !== '') {
            try {
                \FedaPay\FedaPay::setApiKey($key);
                \FedaPay\FedaPay::setEnvironment($env);
                $transaction = \FedaPay\Transaction::create([
                    'description' => 'Test fedapay:check',
                    'amount' => 100,
                    'currency' => ['iso' => 'XOF'],
                ]);
                $this->info('Création de transaction : OK (id '.$transaction->id.')');
            } catch (Throwable $e) {
                $this->error('Création de transaction : '.get_class($e).' : '.mb_substr($e->getMessage(), 0, 300));
            }
        }

        return self::SUCCESS;
    }
}
