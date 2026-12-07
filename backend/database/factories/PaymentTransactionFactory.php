<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\PaymentTransaction;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<PaymentTransaction>
 */
class PaymentTransactionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),
            'fournisseur' => 'paydunya',
            'token' => Str::uuid()->toString(),
            'statut' => 'initie',
            'montant' => fake()->numberBetween(1, 5) * 50000,
            'reference' => null,
        ];
    }
}
