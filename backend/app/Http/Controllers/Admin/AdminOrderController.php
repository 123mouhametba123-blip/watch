<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Validation\Rule;

class AdminOrderController extends Controller
{
    public function __construct(private readonly OrderService $commandes) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $commandes = Order::query()
            ->with(['items', 'user'])
            ->latest()
            ->paginate(min(max($request->integer('per_page', 20), 1), 100))
            ->withQueryString();

        return OrderResource::collection($commandes);
    }

    public function changerStatut(Request $request, Order $order): OrderResource
    {
        $donnees = $request->validate([
            'statut' => ['required', 'string', Rule::in([
                Order::STATUT_EN_ATTENTE,
                Order::STATUT_CONFIRMEE,
                Order::STATUT_PAYEE,
                Order::STATUT_ANNULEE,
                Order::STATUT_ECHOUEE,
            ])],
        ], [
            'statut.required' => 'Le statut est obligatoire.',
            'statut.in' => 'Ce statut est inconnu.',
        ]);

        $commande = $this->commandes->changerStatut($order, $donnees['statut']);

        return new OrderResource($commande->load(['items', 'user']));
    }
}
