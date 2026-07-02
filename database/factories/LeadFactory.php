<?php

namespace Database\Factories;

use App\Models\Lead;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Lead>
 */
class LeadFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
{
    return [
        'name' => fake()->name(),
        'email' => fake()->unique()->safeEmail(),
        'company' => fake()->company(),
        'status' => fake()->randomElement(['new', 'contacted', 'qualified', 'lost']),
        'source' => fake()->randomElement([
    'web',
    'referral',
    'cold_call',
    'event',
    'other',
]),
        'expected_value' => fake()->numberBetween(1000, 100000),

        // Randomly assign to either user 2 or user 5
        'assigned_to' => fake()->randomElement([2, 5]),
       'phone' => fake()->phoneNumber(),
        'created_at' => now(),
        'updated_at' => now(),
    ];
}
}
