<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Minishlink\WebPush\VAPID;

class GenerateVapidKeys extends Command
{
    protected $signature = 'push:vapid';

    protected $description = 'Génère une paire de clés VAPID pour les notifications push (à copier dans .env).';

    public function handle(): int
    {
        $keys = VAPID::createVapidKeys();

        $this->line('VAPID_SUBJECT=mailto:contact@votredomaine.com');
        $this->line('VAPID_PUBLIC_KEY='.$keys['publicKey']);
        $this->line('VAPID_PRIVATE_KEY='.$keys['privateKey']);
        $this->warn('La clé privée est un secret : uniquement dans .env, jamais sur GitHub. Ne régénérez pas les clés une fois des abonnements créés.');

        return self::SUCCESS;
    }
}