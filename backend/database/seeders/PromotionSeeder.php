<?php

namespace Database\Seeders;

use App\Models\Promotion;
use Illuminate\Database\Seeder;

class PromotionSeeder extends Seeder
{
    /**
     * Crée les codes promotionnels de démonstration.
     */
    public function run(): void
    {
        Promotion::updateOrCreate(
            ['code' => 'AURUM10'],
            [
                'libelle' => 'Remise de bienvenue -10 %',
                'type' => Promotion::TYPE_POURCENTAGE,
                'valeur' => 10,
                'minimum' => 0,
                'actif' => true,
                'expires_at' => null,
            ],
        );

        Promotion::updateOrCreate(
            ['code' => 'BIENVENUE'],
            [
                'libelle' => '5 % dès 50 000 FCFA',
                'type' => Promotion::TYPE_POURCENTAGE,
                'valeur' => 5,
                'minimum' => 50000,
                'actif' => true,
                'expires_at' => null,
            ],
        );
    }
}
