<?php

namespace Database\Factories;

use App\Models\Promotion;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Promotion>
 */
class PromotionFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => Str::upper(Str::random(8)),
            'libelle' => 'Remise de bienvenue',
            'type' => Promotion::TYPE_POURCENTAGE,
            'valeur' => fake()->numberBetween(5, 20),
            'minimum' => 0,
            'actif' => true,
            'expires_at' => null,
        ];
    }
}
