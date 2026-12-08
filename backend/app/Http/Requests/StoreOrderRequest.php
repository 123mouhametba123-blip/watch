<?php

namespace App\Http\Requests;

use App\Models\Order;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'client' => ['required', 'array'],
            'client.nom' => ['required', 'string', 'max:150'],
            'client.telephone' => ['required', 'string', 'max:30'],
            'client.ville' => ['required', 'string', 'max:100'],
            'client.adresse' => ['required', 'string', 'max:255'],
            'paiement' => ['required', 'string', Rule::in([
                Order::PAIEMENT_LIVRAISON,
                'wave',
                'orange',
            ])],
            'code_promo' => ['nullable', 'string', 'max:50'],
            'articles' => ['required', 'array', 'min:1', 'max:20'],
            'articles.*.product_id' => ['required', 'integer', 'distinct', 'exists:products,id'],
            'articles.*.quantite' => ['required', 'integer', 'min:1', 'max:10'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'client.nom.required' => 'Le nom du client est obligatoire.',
            'client.telephone.required' => 'Le numéro de téléphone est obligatoire.',
            'client.ville.required' => 'La ville est obligatoire.',
            'client.adresse.required' => "L'adresse de livraison est obligatoire.",
            'paiement.in' => 'Ce mode de paiement n\'est pas pris en charge.',
            'articles.required' => 'Votre panier est vide.',
            'articles.*.product_id.distinct' => 'Un produit ne peut apparaître qu’une seule fois dans le panier.',
            'articles.*.product_id.exists' => "Un des produits n'existe plus.",
            'articles.*.quantite.max' => 'La quantité maximale par article est de 10.',
        ];
    }
}
