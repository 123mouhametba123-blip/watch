<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\PaymentTransaction;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SandboxController extends Controller
{
    public function __construct(
        private readonly OrderService $commandes,
    ) {}

    public function page(string $token): View
    {
        $transaction = $this->transaction($token)->load('order.items');

        return view('paiements.sandbox', [
            'transaction' => $transaction,
        ]);
    }

    public function payer(string $token): RedirectResponse
    {
        $transaction = $this->transaction($token);
        $commande = $transaction->order;
        $reference = 'SANDBOX-'.Str::upper(Str::random(8));

        if ($commande->statut === Order::STATUT_EN_ATTENTE) {
            $this->commandes->confirmerPaiement($commande, $reference, [
                'mode' => 'sandbox',
                'simule' => true,
            ]);
        }

        $transaction->update(['statut' => 'payee', 'reference' => $reference]);

        return redirect()->away($this->urlFrontend([
            'paiement' => 'succes',
            'numero' => $commande->numero,
        ]));
    }

    public function annuler(string $token): RedirectResponse
    {
        $transaction = $this->transaction($token);
        $commande = $transaction->order;

        $transaction->update(['statut' => 'annulee']);

        if ($commande->statut === Order::STATUT_EN_ATTENTE) {
            $this->commandes->annuler($commande, null, [
                'mode' => 'sandbox',
                'simule' => true,
            ]);
        }

        return redirect()->away($this->urlFrontend([
            'paiement' => 'annule',
            'numero' => $commande->numero,
        ]));
    }

    private function transaction(string $token): PaymentTransaction
    {
        $transaction = PaymentTransaction::query()
            ->where('token', $token)
            ->firstOrFail();

        abort_unless(($transaction->payload['mode'] ?? null) === 'sandbox', 404);

        return $transaction;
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
