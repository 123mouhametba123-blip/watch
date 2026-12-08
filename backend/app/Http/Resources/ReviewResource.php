<?php

namespace App\Http\Resources;

use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Review
 */
class ReviewResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'auteur' => $this->auteur,
            'note' => $this->note,
            'commentaire' => $this->commentaire,
            'approuve' => $this->approuve,
            'produit' => $this->whenLoaded('product', fn () => [
                'id' => $this->product->id,
                'nom' => $this->product->nom,
            ]),
            'cree_le' => $this->created_at?->toIso8601String(),
        ];
    }
}
