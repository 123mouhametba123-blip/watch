<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Services\OrderService;
use App\Services\PayDunyaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class OrderController extends Controller
{
    public function __construct(
        private readonly OrderService $commandes,
        private readonly PayDunyaService $paiements,
    ) {}

    public function store(StoreOrderRequest $request): JsonResponse
    {
        $donnees = $request->validated();

        $commande = $this->commandes->creer(
            $request->user()->id,
            $donnees['client'],
            $donnees['paiement'],
            $donnees['articles'],
            $donnees['code_promo'] ?? null,
        );

        if ($donnees['paiement'] === Order::PAIEMENT_LIVRAISON) {
            $commande = $this->commandes->confirmerALaLivraison($commande);

            return response()->json([
                'order' => new OrderResource($commande),
                'payment' => null,
            ], 201);
        }

        $transaction = $this->paiements->demarrer($commande);

        if ($transaction->statut === 'echouee') {
            return response()->json([
                'order' => new OrderResource($commande),
                'payment' => null,
                'message' => "Le paiement n'a pas pu être initialisé. Réessayez.",
            ], 502);
        }

        return response()->json([
            'order' => new OrderResource($commande->fresh()->load('items')),
            'payment' => [
                'mode' => $transaction->payload['mode'] ?? 'paydunya',
                'url' => $this->paiements->urlPaiement($transaction),
                'token' => $transaction->token,
            ],
        ], 201);
    }

    public function mesCommandes(Request $request): AnonymousResourceCollection
    {
        $commandes = $request->user()
            ->orders()
            ->with('items')
            ->latest()
            ->paginate(min(max($request->integer('per_page', 20), 1), 50))
            ->withQueryString();

        return OrderResource::collection($commandes);
    }

    public function show(Request $request, Order $order): OrderResource
    {
        abort_unless(
            $order->estAccessiblePar($request->user()),
            403,
            'Cette commande ne vous appartient pas.',
        );

        return new OrderResource($order->load('items'));
    }
}
