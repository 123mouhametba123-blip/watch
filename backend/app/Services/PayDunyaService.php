<?php

namespace App\Services;

use App\Models\Order;
use App\Models\PaymentTransaction;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class PayDunyaService
{
    private readonly bool $sandbox;

    private readonly string $baseUrl;

    private readonly string $masterKey;

    private readonly string $publicKey;

    private readonly string $privateKey;

    private readonly string $token;

    public function __construct()
    {
        $this->sandbox = (bool) config('paydunya.sandbox');
        $this->baseUrl = rtrim((string) config('paydunya.base_url'), '/');
        $this->masterKey = (string) config('paydunya.master_key');
        $this->publicKey = (string) config('paydunya.public_key');
        $this->privateKey = (string) config('paydunya.private_key');
        $this->token = (string) config('paydunya.token');
    }

    public function estActif(): bool
    {
        return ! $this->sandbox
            && $this->masterKey !== ''
            && $this->publicKey !== ''
            && $this->privateKey !== ''
            && $this->token !== '';
    }

    public function demarrer(Order $commande): PaymentTransaction
    {
        $transaction = $commande->transactions()->create([
            'fournisseur' => 'paydunya',
            'statut' => 'initie',
            'montant' => $commande->total,
        ]);

        if (! $this->estActif()) {
            $transaction->update([
                'token' => (string) Str::uuid(),
                'payload' => ['mode' => 'sandbox'],
            ]);

            return $transaction->refresh();
        }

        $donnees = $this->creerFacture($commande);
        $reussi = ($donnees['response_code'] ?? null) === '00';

        $transaction->update([
            'token' => $donnees['token'] ?? null,
            'statut' => $reussi ? 'initie' : 'echouee',
            'payload' => $donnees,
        ]);

        return $transaction->refresh();
    }

    /**
     * @return array<string, mixed>
     */
    public function creerFacture(Order $commande): array
    {
        $reponse = Http::baseUrl($this->baseUrl)
            ->withHeaders($this->entetes())
            ->connectTimeout(5)
            ->timeout(15)
            ->post('/checkout-invoice/create', [
                'invoice' => [
                    'total_amount' => $commande->total,
                    'description' => 'Commande '.$commande->numero,
                ],
                'store' => [
                    'name' => config('paydunya.store.name'),
                    'tagline' => config('paydunya.store.tagline'),
                    'phone' => config('paydunya.store.phone'),
                    'website' => config('paydunya.store.website'),
                ],
                'custom_data' => [
                    'numero_commande' => $commande->numero,
                ],
                'actions' => [
                    'cancel_url' => $this->urlFrontend([
                        'paiement' => 'annule',
                        'numero' => $commande->numero,
                    ]),
                    'return_url' => route('paiements.retour'),
                    'callback_url' => route('paiements.ipn'),
                ],
            ]);

        if (! $reponse->successful()) {
            return [
                'response_code' => 'erreur_http',
                'response_text' => $reponse->body(),
            ];
        }

        return $reponse->json() ?? [];
    }

    /**
     * @return array{statut: string, payload: array<string, mixed>}
     */
    public function confirmer(string $token): array
    {
        $reponse = Http::baseUrl($this->baseUrl)
            ->withHeaders($this->entetes())
            ->connectTimeout(5)
            ->timeout(15)
            ->retry(2, 200, fn ($exception): bool => $exception instanceof ConnectionException)
            ->get('/checkout-invoice/confirm/'.$token);

        if (! $reponse->successful()) {
            return [
                'statut' => 'echouee',
                'payload' => [
                    'http_status' => $reponse->status(),
                    'body' => $reponse->body(),
                ],
            ];
        }

        $donnees = $reponse->json() ?? [];

        $statut = match ($donnees['status'] ?? null) {
            'completed' => 'payee',
            'cancelled' => 'annulee',
            'pending' => 'en_attente',
            default => 'echouee',
        };

        return ['statut' => $statut, 'payload' => $donnees];
    }

    public function urlPaiement(PaymentTransaction $transaction): string
    {
        if (($transaction->payload['mode'] ?? null) === 'sandbox') {
            return route('paiements.sandbox.page', ['token' => $transaction->token]);
        }

        return (string) ($transaction->payload['invoice_url'] ?? '');
    }

    /**
     * @return array<string, string>
     */
    private function entetes(): array
    {
        return [
            'PAYDUNYA-MASTER-KEY' => $this->masterKey,
            'PAYDUNYA-PUBLIC-KEY' => $this->publicKey,
            'PAYDUNYA-PRIVATE-KEY' => $this->privateKey,
            'PAYDUNYA-TOKEN' => $this->token,
        ];
    }

    /**
     * @param  array<string, string>  $parametres
     */
    private function urlFrontend(array $parametres): string
    {
        $base = rtrim((string) config('paydunya.frontend_url'), '/');

        return $base.'?'.http_build_query($parametres);
    }
}
