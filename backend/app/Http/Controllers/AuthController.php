<?php

namespace App\Http\Controllers;

use App\Http\Requests\ConnexionRequest;
use App\Http\Requests\InscriptionRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function inscription(InscriptionRequest $request): JsonResponse
    {
        $donnees = $request->validated();

        $utilisateur = new User([
            'name' => $donnees['name'],
            'email' => $donnees['email'],
            'password' => $donnees['password'],
        ]);
        $utilisateur->role = User::ROLE_CLIENT;
        $utilisateur->save();

        return response()->json([
            'user' => (new UserResource($utilisateur))->resolve(),
            'token' => $utilisateur->createToken('boutique')->plainTextToken,
        ], 201);
    }

    public function connexion(ConnexionRequest $request): JsonResponse
    {
        $donnees = $request->validated();

        $utilisateur = User::query()->where('email', $donnees['email'])->first();

        if ($utilisateur === null || ! Hash::check($donnees['password'], $utilisateur->password)) {
            throw ValidationException::withMessages([
                'email' => 'Email ou mot de passe incorrect.',
            ]);
        }

        return response()->json([
            'user' => (new UserResource($utilisateur))->resolve(),
            'token' => $utilisateur->createToken('boutique')->plainTextToken,
        ]);
    }

    public function moi(Request $request): JsonResponse
    {
        return response()->json([
            'user' => (new UserResource($request->user()))->resolve(),
        ]);
    }

    public function deconnexion(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json(['message' => 'Déconnexion réussie.']);
    }
}
