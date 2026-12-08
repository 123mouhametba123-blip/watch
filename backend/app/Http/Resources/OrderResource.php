<?php

namespace App\Http\Resources;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Order
 */
class OrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'numero' => $this->numero,
            'statut' => $this->statut,
            'paiement' => $this->paiement,
            'sous_total' => $this->sous_total ?? $this->total,
            'remise' => $this->remise ?? 0,
            'frais_livraison' => $this->frais_livraison ?? 0,
            'code_promo' => $this->code_promo,
            'total' => $this->total,
            'devise' => $this->devise,
            'client' => [
                'nom' => $this->nom_client,
                'telephone' => $this->telephone,
                'ville' => $this->ville,
                'adresse' => $this->adresse,
            ],
            'reference_paiement' => $this->reference_paiement,
            'utilisateur' => $this->whenLoaded('user', fn () => [
                'id' => $this->user->id,
                'nom' => $this->user->name,
                'email' => $this->user->email,
            ]),
            'items' => OrderItemResource::collection($this->whenLoaded('items')),
            'cree_le' => $this->created_at?->toIso8601String(),
        ];
    }
}
