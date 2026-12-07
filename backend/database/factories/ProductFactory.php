<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $seed = Str::uuid()->toString();
        $image = "https://picsum.photos/seed/{$seed}/900/900";

        return [
            'nom' => fake()->unique()->words(2, true),
            'categorie' => fake()->randomElement(['Homme', 'Femme', 'Luxe']),
            'marque' => fake()->randomElement(['Aurum', 'Maison', 'Chronos', 'Nocturne', 'Uhren']),
            'genre' => fake()->randomElement(['Homme', 'Femme', 'Mixte']),
            'prix' => fake()->numberBetween(50, 400) * 1000,
            'materiau' => fake()->randomElement(['Acier inoxydable', 'Acier plaqué or', 'Titane', 'Laiton doré']),
            'bracelet' => fake()->randomElement(['Acier', 'Cuir', 'Maille milanaise', 'Caoutchouc']),
            'diametre' => fake()->numberBetween(26, 46),
            'mouvement' => fake()->randomElement(['Quartz', 'Automatique', 'Mécanique']),
            'etancheite' => fake()->randomElement([30, 50, 100, 200]),
            'verre' => fake()->randomElement(['Minéral', 'Saphir']),
            'garantie' => fake()->randomElement(['1 an', '2 ans', '3 ans']),
            'stock' => fake()->numberBetween(0, 20),
            'nouveau' => fake()->boolean(20),
            'couleurs' => fake()->randomElements(['Or', 'Argent', 'Noir', 'Blanc', 'Bleu', 'Cognac'], 2),
            'description' => fake()->sentence(14),
            'image' => $image,
            'images' => [$image],
        ];
    }
}
