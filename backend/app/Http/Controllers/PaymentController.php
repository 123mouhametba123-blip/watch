<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\PaymentTransaction;
use App\Services\OrderService;
use App\Services\PayDunyaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function __construct(
        private readonly OrderService $commandes,
        private readonly PayDunyaService $paiements,
    ) {}

    public function initier(Request $request, Order $order): JsonResponse
    {
        abort_unless(
            $order->estAccessiblePar($request->user()),
            403,
            'Cette commande ne vous appartient pas.',
        );

        if ($order->statut !== Order::STATUT_EN_ATTENTE) {
            return response()->json(['message' => 'Cette commande ne peut plus être payée.'], 422);
        }

        $transaction = $this->paiements->demarrer($order);

        if ($transaction->statut === 'echouee') {
            return response()->json([
                'message' => "Le paiement n'a pas pu être initialisé.",
                'payment' => null,
            ], 502);
        }

        return response()->json([
            'payment' => [
                'mode' => $transaction->payload['mode'] ?? 'paydunya',
                'url' => $this->paiements->urlPaiement($transaction),
                'token' => $transaction->token,
            ],
        ]);
    }

    public function ipn(Request $request): JsonResponse
    {
        $charge = $request->json()->all();

        if ($charge === []) {
            $decode = json_decode($request->getContent(), true);
            $charge = is_array($decode) ? $decode : [];
        }

        $donnees = $charge['data'] ?? $request->input('data');

        if (is_string($donnees)) {
            $donnees = json_decode($donnees, true) ?: [];
        }

        $token = (string) ($charge['token']
            ?? (is_array($donnees) ? ($donnees['token'] ?? ($donnees['invoice']['token'] ?? null)) : null)
            ?? $request->input('token')
            ?? '');

        $transaction = $token === ''
            ? null
            : PaymentTransaction::query()->where('token', $token)->first();

        if ($transaction === null) {
            return response()->json(['message' => 'Transaction introuvable.'], 404);
        }

        if (($transaction->payload['mode'] ?? null) === 'sandbox' || ! $this->paiements->estActif()) {
            return response()->json(['message' => 'Notification ignorée.']);
        }

        $resultat = $this->paiements->confirmer($token);
        $this->appliquerResultat($transaction, $resultat);

        return response()->json(['message' => 'ok']);
    }

    public function retour(Request $request): RedirectResponse
    {
        $token = (string) $request->query('token', '');

        $transaction = $token === ''
            ? null
            : PaymentTransaction::query()->where('token', $token)->first();

        if ($transaction === null) {
            return redirect()->away($this->urlFrontend([
                'paiement' => 'introuvable',
            ]));
        }

        if (($transaction->payload['mode'] ?? null) !== 'sandbox' && $this->paiements->estActif()) {
            $resultat = $this->paiements->confirmer($token);
            $this->appliquerResultat($transaction, $resultat);
        }

        $commande = $transaction->order->refresh();
        $reussi = in_array($commande->statut, [Order::STATUT_PAYEE, Order::STATUT_CONFIRMEE], true);

        return redirect()->away($this->urlFrontend([
            'paiement' => $reussi ? 'succes' : 'attente',
            'numero' => $commande->numero,
        ]));
    }

    /**
     * @param  array{statut: string, payload: array<string, mixed>}  $resultat
     */
    private function appliquerResultat(PaymentTransaction $transaction, array $resultat): void
    {
        $reference = $resultat['payload']['receipt_url']
            ?? $resultat['payload']['transaction_id']
            ?? $transaction->reference;

        $transaction->update([
            'statut' => $resultat['statut'],
            'reference' => $reference,
            'payload' => array_merge($transaction->payload ?? [], [
                'confirmation' => $resultat['payload'],
            ]),
        ]);

        $commande = $transaction->order;

        if ($resultat['statut'] === 'payee') {
            $this->commandes->confirmerPaiement($commande, $reference, $resultat['payload']);

            return;
        }

        if (in_array($resultat['statut'], ['annulee', 'echouee'], true)) {
            $this->commandes->annuler($commande, $reference, $resultat['payload']);
        }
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
