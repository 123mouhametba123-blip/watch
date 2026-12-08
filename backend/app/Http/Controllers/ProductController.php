<?php

namespace App\Http\Controllers;

use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProductController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $produits = Product::query()
            ->withCount(['avisApprouves as nombre_avis'])
            ->withAvg(['avisApprouves as note_moyenne'], 'note')
            ->recherche($request->string('q')->toString() ?: null)
            ->categorie($request->string('categorie')->toString() ?: null)
            ->prixEntre(
                $request->filled('prix_min') ? $request->integer('prix_min') : null,
                $request->filled('prix_max') ? $request->integer('prix_max') : null,
            )
            ->trier($request->string('tri')->toString() ?: null)
            ->paginate(
                perPage: min(max($request->integer('per_page', 48), 1), 48),
                page: max($request->integer('page', 1), 1),
            )
            ->withQueryString();

        return ProductResource::collection($produits);
    }

    public function show(Product $product): ProductResource
    {
        return new ProductResource(
            $product->loadCount(['avisApprouves as nombre_avis'])
                ->loadAvg(['avisApprouves as note_moyenne'], 'note'),
        );
    }

    public function similaires(Product $product): AnonymousResourceCollection
    {
        $similaires = Product::query()
            ->withCount(['avisApprouves as nombre_avis'])
            ->withAvg(['avisApprouves as note_moyenne'], 'note')
            ->whereKeyNot($product->getKey())
            ->where(function ($query) use ($product): void {
                $query->where('categorie', $product->categorie)
                    ->orWhere('marque', $product->marque);
            })
            ->orderByRaw('CASE WHEN marque = ? THEN 0 ELSE 1 END', [$product->marque])
            ->orderByDesc('stock')
            ->limit(4)
            ->get();

        return ProductResource::collection($similaires);
    }
}
