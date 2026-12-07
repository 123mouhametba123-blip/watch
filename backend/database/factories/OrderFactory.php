<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'numero' => 'CMD-'.Str::upper(Str::random(8)),
            'nom_client' => fake()->name(),
            'telephone' => fake()->numerify('77#######'),
            'ville' => fake()->randomElement(['Dakar', 'Thiès', 'Saint-Louis', 'Touba']),
            'adresse' => fake()->streetAddress(),
            'paiement' => fake()->randomElement(['livraison', 'wave', 'orange']),
            'statut' => Order::STATUT_EN_ATTENTE,
            'total' => fake()->numberBetween(1, 5) * 50000,
            'devise' => 'FCFA',
        ];
    }
}
