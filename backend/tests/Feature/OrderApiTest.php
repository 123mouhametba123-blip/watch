<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class OrderApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_cree_une_commande_a_la_livraison_et_decremente_le_stock(): void
    {
        $client = User::factory()->create();
        Sanctum::actingAs($client);

        $produit = Product::factory()->create(['prix' => 100000, 'stock' => 5]);

        $response = $this->postJson('/api/v1/commandes', $this->donneesCommande([
            ['product_id' => $produit->id, 'quantite' => 2],
        ]));

        $response
            ->assertCreated()
            ->assertJsonPath('order.statut', Order::STATUT_CONFIRMEE)
            ->assertJsonPath('order.total', 200000)
            ->assertJsonPath('payment', null);

        $this->assertSame(3, $produit->fresh()->stock);
        $this->assertDatabaseHas('orders', [
            'user_id' => $client->id,
            'total' => 200000,
            'statut' => Order::STATUT_CONFIRMEE,
            'paiement' => 'livraison',
        ]);
    }

    public function test_refuse_une_commande_si_le_stock_est_insuffisant(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $produit = Product::factory()->create(['stock' => 1]);

        $response = $this->postJson('/api/v1/commandes', $this->donneesCommande([
            ['product_id' => $produit->id, 'quantite' => 2],
        ]));

        $response->assertUnprocessable()->assertJsonValidationErrors('articles');

        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(1, $produit->fresh()->stock);
    }

    public function test_cree_une_commande_en_ligne_et_retourne_une_url_sandbox(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $produit = Product::factory()->create(['prix' => 70000, 'stock' => 4]);

        $response = $this->postJson('/api/v1/commandes', $this->donneesCommande([
            ['product_id' => $produit->id, 'quantite' => 1],
        ], 'wave'));

        $response
            ->assertCreated()
            ->assertJsonPath('order.statut', Order::STATUT_EN_ATTENTE)
            ->assertJsonPath('payment.mode', 'sandbox');

        $this->assertStringContainsString(
            '/api/v1/paiements/sandbox/',
            (string) $response->json('payment.url'),
        );
        $this->assertSame(3, $produit->fresh()->stock);
    }

    public function test_refuse_les_doublons_de_produits_dans_le_panier(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $produit = Product::factory()->create(['stock' => 10]);

        $this->postJson('/api/v1/commandes', $this->donneesCommande([
            ['product_id' => $produit->id, 'quantite' => 2],
            ['product_id' => $produit->id, 'quantite' => 2],
        ]))->assertUnprocessable()->assertJsonValidationErrors('articles.0.product_id');

        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(10, $produit->fresh()->stock);
    }

    public function test_l_annulation_restaure_le_stock_reserve(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $produit = Product::factory()->create(['stock' => 3]);

        $creation = $this->postJson('/api/v1/commandes', $this->donneesCommande([
            ['product_id' => $produit->id, 'quantite' => 2],
        ], 'wave'))->assertCreated();

        $this->assertSame(1, $produit->fresh()->stock);

        $commande = Order::query()->where('numero', $creation->json('order.numero'))->firstOrFail();
        app(OrderService::class)->annuler($commande);

        $this->assertSame(3, $produit->fresh()->stock);
        $this->assertFalse($commande->fresh()->stock_reserve);
        $this->assertSame(Order::STATUT_ANNULEE, $commande->fresh()->statut);
    }

    public function test_initialise_une_facture_paydunya_quand_le_mode_reel_est_active(): void
    {
        config()->set([
            'paydunya.sandbox' => false,
            'paydunya.master_key' => 'master',
            'paydunya.public_key' => 'public',
            'paydunya.private_key' => 'private',
            'paydunya.token' => 'token',
        ]);

        Http::preventStrayRequests();
        Http::fake([
            'app.paydunya.com/*' => Http::response([
                'response_code' => '00',
                'response_text' => 'OK',
                'token' => 'abc123',
                'invoice_url' => 'https://paydunya.test/invoice/abc123',
            ]),
        ]);

        Sanctum::actingAs(User::factory()->create());

        $produit = Product::factory()->create(['prix' => 55000, 'stock' => 2]);

        $response = $this->postJson('/api/v1/commandes', $this->donneesCommande([
            ['product_id' => $produit->id, 'quantite' => 1],
        ], 'orange'));

        $response
            ->assertCreated()
            ->assertJsonPath('payment.mode', 'paydunya')
            ->assertJsonPath('payment.url', 'https://paydunya.test/invoice/abc123')
            ->assertJsonPath('payment.token', 'abc123');

        Http::assertSent(fn (Request $request): bool => str_contains($request->url(), 'checkout-invoice/create')
            && $request['invoice']['total_amount'] === 55000);
    }

    public function test_applique_le_prix_promo_lors_de_la_commande(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $produit = Product::factory()->create([
            'prix' => 100000,
            'prix_promo' => 75000,
            'stock' => 5,
        ]);

        $response = $this->postJson('/api/v1/commandes', $this->donneesCommande([
            ['product_id' => $produit->id, 'quantite' => 2],
        ]));

        $response
            ->assertCreated()
            ->assertJsonPath('order.total', 150000)
            ->assertJsonPath('order.items.0.prix', 75000);
    }

    /**
     * @param  list<array{product_id: int, quantite: int}>  $articles
     * @return array<string, mixed>
     */
    private function donneesCommande(array $articles, string $paiement = 'livraison'): array
    {
        return [
            'client' => [
                'nom' => 'Awa Diop',
                'telephone' => '771234567',
                'ville' => 'Dakar',
                'adresse' => 'Rue 10, Plateau',
            ],
            'paiement' => $paiement,
            'articles' => $articles,
        ];
    }
}
