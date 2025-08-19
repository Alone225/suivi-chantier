<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PaymentSchedule>
 */
class PaymentScheduleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'due_date' => $this->faker->dateTimeBetween('+1 week', '+1 year'),
            'amount' => $this->faker->randomFloat(2, 1000, 20000),
            'status' => $this->faker->randomElement(['Pending', 'Paid', 'Overdue']),
        ];
    }
}
