<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\ReviewResource;
use App\Models\Review;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class AdminReviewController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $avis = Review::query()
            ->with('product:id,nom')
            ->when($request->filled('approuve'), fn ($query) => $query->where(
                'approuve',
                $request->boolean('approuve'),
            ))
            ->latest()
            ->paginate(min(max($request->integer('per_page', 20), 1), 100))
            ->withQueryString();

        return ReviewResource::collection($avis);
    }

    public function moderer(Request $request, Review $review): JsonResponse
    {
        $donnees = $request->validate([
            'approuve' => ['required', 'boolean'],
        ]);

        $review->update(['approuve' => $donnees['approuve']]);

        return response()->json([
            'data' => (new ReviewResource($review->load('product:id,nom')))->resolve(),
            'message' => $donnees['approuve'] ? 'Avis publié.' : 'Avis masqué.',
        ]);
    }

    public function destroy(Review $review): JsonResponse
    {
        $review->delete();

        return response()->json(['message' => 'Avis supprimé.']);
    }
}
