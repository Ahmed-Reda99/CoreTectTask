<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Contract>
 */
class ContractFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startDate = fake()->dateTimeBetween('-1 month', 'now')->format('Y-m-d');
        $endDate = fake()->dateTimeBetween($startDate, '+1 month')->format('Y-m-d');

        return [
            'tenant_id' => random_int(1, 2),
            'unit_name' => fake()->sentence(2),
            'customer_name' => fake()->name(),
            'rent_amount' => fake()->randomFloat(2, 500, 5000),
            'start_date' => $startDate,
            'end_date' => $endDate,
            'status' => random_int(1, 4),
        ];
    }
}
