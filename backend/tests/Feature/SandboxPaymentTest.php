<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\PaymentTransaction;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class SandboxPaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_le_paiement_sandbox_confirme_la_commande_et_decremente_le_stock(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $produit = Product::factory()->create(['prix' => 50000, 'stock' => 3]);

        $creation = $this->postJson('/api/v1/commandes', [
            'client' => [
                'nom' => 'Moussa Ba',
                'telephone' => '781112233',
                'ville' => 'Thiès',
                'adresse' => 'Quartier Nord',
            ],
            'paiement' => 'wave',
            'articles' => [['product_id' => $produit->id, 'quantite' => 2]],
        ])->assertCreated();

        $token = (string) $creation->json('payment.token');
        $numero = (string) $creation->json('order.numero');

        $this->get('/api/v1/paiements/sandbox/'.$token)
            ->assertOk()
            ->assertSee($produit->nom)
            ->assertSee('Simulation de paiement');

        $this->post('/api/v1/paiements/sandbox/'.$token.'/payer')
            ->assertRedirectContains('paiement=succes')
            ->assertRedirectContains('numero='.$numero);

        $commande = Order::query()->where('numero', $numero)->firstOrFail();

        $this->assertSame(Order::STATUT_PAYEE, $commande->statut);
        $this->assertSame(1, $produit->fresh()->stock);
        $this->assertDatabaseHas('payment_transactions', [
            'order_id' => $commande->id,
            'token' => $token,
            'statut' => 'payee',
        ]);
    }

    public function test_l_annulation_sandbox_annule_la_commande_sans_toucher_au_stock(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $produit = Product::factory()->create(['prix' => 50000, 'stock' => 3]);

        $creation = $this->postJson('/api/v1/commandes', [
            'client' => [
                'nom' => 'Fatou Ndiaye',
                'telephone' => '765554433',
                'ville' => 'Dakar',
                'adresse' => 'Almadies',
            ],
            'paiement' => 'orange',
            'articles' => [['product_id' => $produit->id, 'quantite' => 1]],
        ])->assertCreated();

        $token = (string) $creation->json('payment.token');
        $numero = (string) $creation->json('order.numero');

        $this->post('/api/v1/paiements/sandbox/'.$token.'/annuler')
            ->assertRedirectContains('paiement=annule')
            ->assertRedirectContains('numero='.$numero);

        $commande = Order::query()->where('numero', $numero)->firstOrFail();

        $this->assertSame(Order::STATUT_ANNULEE, $commande->statut);
        $this->assertSame(3, $produit->fresh()->stock);
        $this->assertSame(
            'annulee',
            PaymentTransaction::query()->where('token', $token)->value('statut'),
        );
    }

    public function test_un_token_inconnu_renvoie_une_erreur_404(): void
    {
        $this->get('/api/v1/paiements/sandbox/token-inexistant')->assertNotFound();
    }
}
