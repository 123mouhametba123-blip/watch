<?php

namespace App\Http\Controllers;

use App\Models\Promotion;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PromotionController extends Controller
{
    public function verifier(Request $request): JsonResponse
    {
        $donnees = $request->validate([
            'code' => ['required', 'string', 'max:50'],
            'sous_total' => ['required', 'integer', 'min:0'],
        ], [
            'code.required' => 'Entrez un code promo.',
        ]);

        $promotion = Promotion::trouverActif($donnees['code']);

        if ($promotion === null) {
            return response()->json([
                'message' => "Ce code promo n'est pas valide ou a expiré.",
            ], 422);
        }

        if ($donnees['sous_total'] < $promotion->minimum) {
            return response()->json([
                'message' => 'Ce code s’applique à partir de '
                    .number_format($promotion->minimum, 0, ',', ' ')
                    .' FCFA d’achat.',
            ], 422);
        }

        return response()->json([
            'code' => $promotion->code,
            'libelle' => $promotion->libelle,
            'remise' => $promotion->remisePour($donnees['sous_total']),
        ]);
    }
}
