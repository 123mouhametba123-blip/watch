<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AdminApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_client_ne_peut_pas_acceder_a_l_espace_admin(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->getJson('/api/v1/admin/commandes')->assertForbidden();
        $this->getJson('/api/v1/admin/produits')->assertForbidden();
    }

    public function test_un_admin_peut_creer_modifier_et_supprimer_un_produit(): void
    {
        Sanctum::actingAs(User::factory()->admin()->create());

        $creation = $this->postJson('/api/v1/admin/produits', [
            'nom' => 'Aurum Test',
            'categorie' => 'Homme',
            'marque' => 'Aurum',
            'prix' => 120000,
            'stock' => 3,
            'description' => 'Une montre de test.',
            'image' => 'https://example.com/montre.jpg',
        ])->assertCreated()->assertJsonPath('data.nom', 'Aurum Test');

        $identifiant = $creation->json('data.id');

        $this->patchJson('/api/v1/admin/produits/'.$identifiant, [
            'prix' => 130000,
            'prix_promo' => 99000,
            'stock' => 9,
        ])
            ->assertOk()
            ->assertJsonPath('data.prix', 130000)
            ->assertJsonPath('data.prix_promo', 99000)
            ->assertJsonPath('data.prix_original', 130000)
            ->assertJsonPath('data.stock', 9);

        $this->patchJson('/api/v1/admin/produits/'.$identifiant, [
            'prix_promo' => null,
        ])
            ->assertOk()
            ->assertJsonMissingPath('data.prix_promo');

        $this->deleteJson('/api/v1/admin/produits/'.$identifiant)->assertOk();

        $this->assertDatabaseMissing('products', ['id' => $identifiant]);
    }

    public function test_un_admin_liste_et_change_le_statut_des_commandes(): void
    {
        Sanctum::actingAs(User::factory()->admin()->create());

        $produit = Product::factory()->create(['prix' => 100000, 'stock' => 5]);
        $commande = Order::factory()->create([
            'paiement' => 'livraison',
            'statut' => Order::STATUT_EN_ATTENTE,
            'total' => 100000,
        ]);

        $commande->items()->create([
            'product_id' => $produit->id,
            'nom' => $produit->nom,
            'prix' => 100000,
            'quantite' => 2,
        ]);

        $this->getJson('/api/v1/admin/commandes')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.numero', $commande->numero)
            ->assertJsonPath('data.0.utilisateur.email', $commande->user->email);

        $this->patchJson('/api/v1/admin/commandes/'.$commande->numero.'/statut', [
            'statut' => Order::STATUT_CONFIRMEE,
        ])
            ->assertOk()
            ->assertJsonPath('data.statut', Order::STATUT_CONFIRMEE);

        $this->assertSame(3, $produit->fresh()->stock);
    }
}
