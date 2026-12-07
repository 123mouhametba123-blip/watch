<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Crée ou met à jour le compte administrateur défini dans le .env.
     */
    public function run(): void
    {
        $email = (string) env('ADMIN_EMAIL', '');
        $motDePasse = (string) env('ADMIN_PASSWORD', '');

        if ($email === '' || $motDePasse === '') {
            $this->command?->warn('ADMIN_EMAIL ou ADMIN_PASSWORD absent : compte admin non créé.');

            return;
        }

        $administrateur = User::query()->firstOrNew(['email' => $email]);
        $administrateur->fill([
            'name' => (string) env('ADMIN_NAME', 'Administrateur'),
            'password' => $motDePasse,
        ]);
        $administrateur->role = User::ROLE_ADMIN;
        $administrateur->save();

        $this->command?->info("Compte administrateur prêt : {$email}");
    }
}
