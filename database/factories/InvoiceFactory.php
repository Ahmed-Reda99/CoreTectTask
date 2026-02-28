<?php

namespace Database\Factories;

use App\Enums\ContractStatus;
use App\Models\Contract;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Invoice>
 */
class InvoiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'contract_id' => Contract::factory()->state([
                'status' => ContractStatus::active->value,
            ]),
            'subtotal' => fake()->randomFloat(2, 100, 500),
            'tax_amount' => fake()->randomFloat(2, 10, 50),
            'total' => fake()->randomFloat(2, 100, 500),
            'status' => random_int(1, 5),
            'due_date' => fake()->dateTimeBetween('-1 month', '+1 month')->format('Y-m-d'),
        ];
    }
}
