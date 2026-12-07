<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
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
        $presence = $this->isMethod('post') ? 'required' : 'sometimes';

        return [
            'nom' => [$presence, 'string', 'max:150'],
            'categorie' => [$presence, 'string', 'max:50'],
            'marque' => [$presence, 'string', 'max:100'],
            'genre' => ['nullable', 'string', 'max:20'],
            'prix' => [$presence, 'integer', 'min:0', 'max:100000000'],
            'prix_promo' => ['sometimes', 'nullable', 'integer', 'min:0', 'max:'.config('products.max_prix', 100000000)],
            'materiau' => ['sometimes', 'string', 'max:100'],
            'bracelet' => ['sometimes', 'string', 'max:100'],
            'diametre' => ['sometimes', 'integer', 'min:20', 'max:60'],
            'mouvement' => ['sometimes', 'string', 'max:50'],
            'etancheite' => ['sometimes', 'integer', 'min:0', 'max:1000'],
            'verre' => ['sometimes', 'string', 'max:50'],
            'garantie' => ['sometimes', 'string', 'max:50'],
            'stock' => [$presence, 'integer', 'min:0', 'max:10000'],
            'nouveau' => ['sometimes', 'boolean'],
            'couleurs' => ['sometimes', 'array'],
            'couleurs.*' => ['string', 'max:30'],
            'description' => [$presence, 'string', 'max:2000'],
            'image' => [$presence, 'string', 'max:2048'],
            'images' => ['sometimes', 'array'],
            'images.*' => ['string', 'max:2048'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nom.required' => 'Le nom du produit est obligatoire.',
            'categorie.required' => 'La catégorie est obligatoire.',
            'marque.required' => 'La marque est obligatoire.',
            'prix.required' => 'Le prix est obligatoire.',
            'prix.integer' => 'Le prix doit être un nombre entier.',
            'prix_promo.integer' => 'Le prix soldes doit être un nombre entier.',
            'prix_promo.min' => 'Le prix soldes ne peut pas être négatif.',
            'stock.required' => 'Le stock est obligatoire.',
            'description.required' => 'La description est obligatoire.',
            'image.required' => "L'image principale est obligatoire.",
        ];
    }
}
