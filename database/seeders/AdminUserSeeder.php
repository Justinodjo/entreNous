<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AdminUserSeeder extends Seeder
{
    /**
     * Crée le premier administrateur à partir de ADMIN_NAME / ADMIN_EMAIL / ADMIN_PASSWORD (.env).
     * Aucun mot de passe n'est écrit dans le dépôt : s'il est absent, un mot de passe aléatoire est généré et affiché une seule fois.
     */
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@entre-nous.example');

        if (User::where('email', $email)->exists()) {
            return;
        }

        $password = env('ADMIN_PASSWORD') ?: Str::password(16, symbols: false);

        User::create([
            'name' => env('ADMIN_NAME', 'Administrateur'),
            'email' => $email,
            'password' => $password,
            'role' => UserRole::Admin,
            'is_active' => true,
        ]);

        if (! env('ADMIN_PASSWORD') && $this->command) {
            $this->command->warn("Compte administrateur créé : {$email} — mot de passe généré (à noter maintenant) : {$password}");
        }
    }
}
