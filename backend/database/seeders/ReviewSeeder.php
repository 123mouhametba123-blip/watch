<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    /**
     * Ajoute quelques avis clients approuvés sur les premiers produits.
     */
    public function run(): void
    {
        $avis = [
            ['auteur' => 'Awa D.', 'note' => 5, 'commentaire' => 'Superbe finition, exactement comme sur les photos. Livraison rapide à Dakar.'],
            ['auteur' => 'Cheikh N.', 'note' => 4, 'commentaire' => 'Très belle montre, le bracelet est confortable. Emballage soigné.'],
            ['auteur' => 'Fatou S.', 'note' => 5, 'commentaire' => 'Achat cadeau réussi, la personne était ravie. Service client au top.'],
        ];

        Product::query()->orderBy('id')->take(8)->get()->each(function (Product $produit) use ($avis): void {
            foreach ($avis as $index => $avisClient) {
                Review::firstOrCreate(
                    [
                        'product_id' => $produit->id,
                        'auteur' => $avisClient['auteur'],
                    ],
                    [
                        'note' => $avisClient['note'],
                        'commentaire' => $avisClient['commentaire'],
                        'approuve' => true,
                    ],
                );
            }
        });
    }
}
