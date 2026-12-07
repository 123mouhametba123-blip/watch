<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class AdminProductController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $produits = Product::query()
            ->orderByDesc('id')
            ->paginate(min(max($request->integer('per_page', 48), 1), 100))
            ->withQueryString();

        return ProductResource::collection($produits);
    }

    public function store(ProductRequest $request): JsonResponse
    {
        $donnees = $request->validated();
        $donnees['prix_promo'] = $this->normaliserPrixPromo($donnees['prix_promo'] ?? null, (int) $donnees['prix']);

        $produit = Product::create($this->avecDefauts($donnees));

        return response()->json([
            'data' => (new ProductResource($produit))->resolve(),
        ], 201);
    }

    public function update(ProductRequest $request, Product $product): ProductResource
    {
        $donnees = $request->validated();
        $prix = (int) ($donnees['prix'] ?? $product->prix);

        if (array_key_exists('prix_promo', $donnees)) {
            $donnees['prix_promo'] = $this->normaliserPrixPromo($donnees['prix_promo'], $prix);
        } elseif ($product->prix_promo !== null) {
            $donnees['prix_promo'] = $this->normaliserPrixPromo($product->prix_promo, $prix);
        }

        if (array_key_exists('images', $donnees) && $donnees['images'] === []) {
            $donnees['images'] = [$donnees['image'] ?? $product->image];
        }

        $product->update($donnees);

        return new ProductResource($product->fresh());
    }

    public function destroy(Product $product): JsonResponse
    {
        if ($product->items()->exists()) {
            return response()->json([
                'message' => 'Ce produit ne peut pas être supprimé car il est lié à une commande existante.',
            ], 422);
        }

        $product->delete();

        return response()->json(['message' => 'Produit supprimé.']);
    }

    /**
     * @param  array<string, mixed>  $donnees
     * @return array<string, mixed>
     */
    private function avecDefauts(array $donnees): array
    {
        $donnees += [
            'genre' => null,
            'materiau' => 'Acier inoxydable',
            'bracelet' => 'Acier',
            'diametre' => 40,
            'mouvement' => 'Quartz',
            'etancheite' => 30,
            'verre' => 'Minéral',
            'garantie' => '2 ans',
            'nouveau' => false,
            'couleurs' => ['Or'],
        ];

        if (empty($donnees['couleurs'])) {
            $donnees['couleurs'] = ['Or'];
        }

        if (empty($donnees['images'])) {
            $donnees['images'] = [$donnees['image']];
        }

        return $donnees;
    }

    private function normaliserPrixPromo(mixed $prixPromo, int $prix): ?int
    {
        if ($prixPromo === null) {
            return null;
        }

        $valeur = (int) $prixPromo;

        return ($valeur > 0 && $valeur < $prix) ? $valeur : null;
    }
}
