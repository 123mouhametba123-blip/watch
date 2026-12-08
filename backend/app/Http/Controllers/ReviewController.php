<?php

namespace App\Http\Controllers;

use App\Http\Resources\ReviewResource;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Product $product): JsonResponse
    {
        $avis = $product->avisApprouves()->latest()->get();

        return response()->json([
            'data' => ReviewResource::collection($avis)->resolve(),
            'note_moyenne' => round((float) $avis->avg('note'), 1),
            'nombre_avis' => $avis->count(),
        ]);
    }

    public function store(Request $request, Product $product): JsonResponse
    {
        $donnees = $request->validate([
            'note' => ['required', 'integer', 'min:1', 'max:5'],
            'commentaire' => ['nullable', 'string', 'max:1000'],
        ], [
            'note.required' => 'Choisissez une note.',
            'note.min' => 'La note doit être comprise entre 1 et 5.',
            'note.max' => 'La note doit être comprise entre 1 et 5.',
        ]);

        $utilisateur = $request->user();

        $avis = Review::updateOrCreate(
            [
                'product_id' => $product->id,
                'user_id' => $utilisateur->id,
            ],
            [
                'auteur' => $utilisateur->name,
                'note' => $donnees['note'],
                'commentaire' => $donnees['commentaire'] ?? null,
                'approuve' => false,
            ],
        );

        return response()->json([
            'message' => 'Merci ! Votre avis sera publié après validation.',
            'data' => (new ReviewResource($avis))->resolve(),
        ], 201);
    }
}
