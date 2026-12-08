<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminUploadController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'image' => ['required', 'file', 'image', 'max:4096'],
        ], [
            'image.required' => 'Choisissez une image.',
            'image.image' => 'Le fichier doit être une image.',
            'image.max' => "L'image ne doit pas dépasser 4 Mo.",
        ]);

        $fichier = $request->file('image');
        $dossier = public_path('uploads/produits');

        if (! is_dir($dossier)) {
            mkdir($dossier, 0755, true);
        }

        $nom = Str::uuid().'.'.strtolower($fichier->getClientOriginalExtension() ?: 'jpg');
        $fichier->move($dossier, $nom);

        return response()->json([
            'url' => url('/uploads/produits/'.$nom),
        ], 201);
    }
}
