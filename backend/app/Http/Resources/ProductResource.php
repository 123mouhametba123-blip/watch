<?php

namespace App\Http\Resources;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Product
 */
class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $data = [
            'id' => $this->id,
            'nom' => $this->nom,
            'categorie' => $this->categorie,
            'marque' => $this->marque,
            'genre' => $this->genre,
            'prix' => $this->prix,
            'materiau' => $this->materiau,
            'bracelet' => $this->bracelet,
            'diametre' => $this->diametre,
            'mouvement' => $this->mouvement,
            'etancheite' => $this->etancheite,
            'verre' => $this->verre,
            'garantie' => $this->garantie,
            'stock' => $this->stock,
            'nouveau' => $this->nouveau,
            'couleurs' => $this->couleurs ?? [],
            'description' => $this->description,
            'image' => $this->image,
            'images' => $this->images ?? [],
            'note_moyenne' => $this->note_moyenne !== null ? round((float) $this->note_moyenne, 1) : null,
            'nombre_avis' => (int) ($this->nombre_avis ?? 0),
        ];

        if ($this->aPromo()) {
            $data['prix_promo'] = $this->prix_promo;
            $data['prix_original'] = $this->prix;
        }

        return $data;
    }
}
