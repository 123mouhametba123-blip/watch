<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Review>
 */
class ReviewFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'user_id' => null,
            'auteur' => fake()->firstName().' '.mb_substr(fake()->lastName(), 0, 1).'.',
            'note' => fake()->numberBetween(3, 5),
            'commentaire' => fake()->sentence(12),
            'approuve' => true,
        ];
    }
}
