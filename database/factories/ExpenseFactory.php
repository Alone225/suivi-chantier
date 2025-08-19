<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Expense>
 */
class ExpenseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'type' => $this->faker->randomElement(['MainOeuvre', 'Materiel', 'Transport', 'Autre']),
            'beneficiary' => $this->faker->company(),
            'amount' => $this->faker->randomFloat(2, 50, 2000),
            'date' => $this->faker->dateTimeThisYear(),
            'description' => $this->faker->sentence(),
        ];
    }
}
