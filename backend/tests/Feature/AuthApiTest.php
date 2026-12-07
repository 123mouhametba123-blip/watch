<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_visiteur_ne_peut_pas_creer_de_commande(): void
    {
        $produit = Product::factory()->create(['stock' => 5]);

        $this->postJson('/api/v1/commandes', $this->donneesCommande($produit))
            ->assertUnauthorized();
    }

    public function test_l_inscription_cree_un_client_et_un_jeton(): void
    {
        $response = $this->postJson('/api/v1/auth/inscription', [
            'name' => 'Awa Diop',
            'email' => 'awa@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response
            ->assertCreated()
            ->assertJsonPath('user.role', User::ROLE_CLIENT)
            ->assertJsonPath('user.email', 'awa@example.com')
            ->assertJsonStructure(['user' => ['id', 'name', 'email', 'role'], 'token']);

        $this->assertDatabaseHas('users', [
            'email' => 'awa@example.com',
            'role' => User::ROLE_CLIENT,
        ]);
    }

    public function test_l_inscription_ne_permet_pas_de_devenir_admin(): void
    {
        $this->postJson('/api/v1/auth/inscription', [
            'name' => 'Faux Admin',
            'email' => 'faux@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'role' => User::ROLE_ADMIN,
        ])->assertUnprocessable()->assertJsonValidationErrors('role');
    }

    public function test_un_client_et_un_admin_peuvent_se_connecter(): void
    {
        User::factory()->create(['email' => 'client@example.com', 'password' => 'secret123']);
        User::factory()->admin()->create(['email' => 'admin@example.com', 'password' => 'secret123']);

        $this->postJson('/api/v1/auth/connexion', [
            'email' => 'client@example.com',
            'password' => 'secret123',
        ])->assertOk()->assertJsonPath('user.role', User::ROLE_CLIENT);

        $this->postJson('/api/v1/auth/connexion', [
            'email' => 'admin@example.com',
            'password' => 'secret123',
        ])->assertOk()->assertJsonPath('user.role', User::ROLE_ADMIN);
    }

    public function test_un_mauvais_mot_de_passe_est_refuse(): void
    {
        User::factory()->create(['email' => 'client@example.com', 'password' => 'secret123']);

        $this->postJson('/api/v1/auth/connexion', [
            'email' => 'client@example.com',
            'password' => 'mauvais',
        ])->assertUnprocessable()->assertJsonValidationErrors('email');
    }

    public function test_moi_et_deconnexion_avec_un_jeton(): void
    {
        $client = User::factory()->create();
        $jeton = $client->createToken('test')->plainTextToken;

        $this->withHeader('Authorization', 'Bearer '.$jeton)
            ->getJson('/api/v1/auth/moi')
            ->assertOk()
            ->assertJsonPath('user.email', $client->email);

        $this->withHeader('Authorization', 'Bearer '.$jeton)
            ->postJson('/api/v1/auth/deconnexion')
            ->assertOk();

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_un_client_ne_voit_que_ses_propres_commandes(): void
    {
        $client = User::factory()->create();
        $autre = User::factory()->create();

        $commande = Order::factory()->create(['user_id' => $client->id]);
        $commandeAutre = Order::factory()->create(['user_id' => $autre->id]);

        Sanctum::actingAs($client);

        $this->getJson('/api/v1/mes-commandes')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.numero', $commande->numero);

        $this->getJson('/api/v1/commandes/'.$commande->numero)->assertOk();
        $this->getJson('/api/v1/commandes/'.$commandeAutre->numero)->assertForbidden();
    }

    /**
     * @return array<string, mixed>
     */
    private function donneesCommande(Product $produit): array
    {
        return [
            'client' => [
                'nom' => 'Awa Diop',
                'telephone' => '771234567',
                'ville' => 'Dakar',
                'adresse' => 'Rue 10, Plateau',
            ],
            'paiement' => 'livraison',
            'articles' => [['product_id' => $produit->id, 'quantite' => 1]],
        ];
    }
}
