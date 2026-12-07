<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_liste_les_produits_avec_pagination_et_structure_attendue(): void
    {
        Product::factory()->count(3)->create();

        $response = $this->getJson('/api/v1/produits');

        $response
            ->assertOk()
            ->assertJsonCount(3, 'data')
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id', 'nom', 'categorie', 'marque', 'prix', 'materiau',
                        'bracelet', 'diametre', 'mouvement', 'stock', 'nouveau',
                        'couleurs', 'description', 'image', 'images',
                    ],
                ],
                'meta' => ['current_page', 'last_page', 'per_page', 'total'],
            ]);
    }

    public function test_filtre_les_produits_par_categorie_et_prix(): void
    {
        Product::factory()->create(['categorie' => 'Femme', 'prix' => 80000]);
        Product::factory()->create(['categorie' => 'Homme', 'prix' => 250000]);
        Product::factory()->create(['categorie' => 'Femme', 'prix' => 350000]);

        $response = $this->getJson('/api/v1/produits?categorie=Femme&prix_max=100000');

        $response->assertOk()->assertJsonCount(1, 'data');
        $this->assertSame('Femme', $response->json('data.0.categorie'));
    }

    public function test_affiche_un_produit(): void
    {
        $produit = Product::factory()->create();

        $this->getJson('/api/v1/produits/'.$produit->id)
            ->assertOk()
            ->assertJsonPath('data.id', $produit->id)
            ->assertJsonPath('data.nom', $produit->nom);
    }

    public function test_filtre_et_trie_selon_le_prix_promo_effectif(): void
    {
        $enPromo = Product::factory()->create([
            'prix' => 150000,
            'prix_promo' => 80000,
        ]);
        $normal = Product::factory()->create([
            'prix' => 120000,
            'prix_promo' => null,
        ]);

        $this->getJson('/api/v1/produits?prix_max=100000')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $enPromo->id)
            ->assertJsonPath('data.0.prix_promo', 80000)
            ->assertJsonPath('data.0.prix_original', 150000);

        $tri = $this->getJson('/api/v1/produits?tri=prix-asc')->assertOk();
        $this->assertSame([$enPromo->id, $normal->id], array_column($tri->json('data'), 'id'));
    }
}
