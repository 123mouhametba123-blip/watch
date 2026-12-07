<?php

namespace App\Http\Resources;

use App\Models\PaymentTransaction;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin PaymentTransaction
 */
class PaymentTransactionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'fournisseur' => $this->fournisseur,
            'token' => $this->token,
            'statut' => $this->statut,
            'montant' => $this->montant,
            'reference' => $this->reference,
            'cree_le' => $this->created_at?->toIso8601String(),
        ];
    }
}
