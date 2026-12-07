<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

class ProductSeeder extends Seeder
{
    /**
     * Importe le catalogue exporté depuis le frontend (src/montres.js).
     */
    public function run(): void
    {
        $chemin = database_path('seeders/montres.json');

        if (! is_file($chemin)) {
            $this->command?->warn('Fichier montres.json introuvable, aucun produit importé.');

            return;
        }

        $montres = json_decode((string) file_get_contents($chemin), true);

        if (! is_array($montres)) {
            return;
        }

        foreach ($montres as $montre) {
            $donnees = Arr::only($montre, [
                'id',
                'nom',
                'categorie',
                'marque',
                'genre',
                'prix',
                'materiau',
                'bracelet',
                'diametre',
                'mouvement',
                'etancheite',
                'verre',
                'garantie',
                'stock',
                'nouveau',
                'couleurs',
                'description',
                'image',
                'images',
            ]);

            $prixPromo = $montre['prix_promo'] ?? null;
            $donnees['prix_promo'] = (is_numeric($prixPromo) && (int) $prixPromo > 0 && (int) $prixPromo < (int) $donnees['prix'])
                ? (int) $prixPromo
                : null;

            Product::updateOrCreate(
                ['id' => $montre['id']],
                $donnees,
            );
        }

        $this->command?->info(count($montres).' montres importées.');
    }
}
