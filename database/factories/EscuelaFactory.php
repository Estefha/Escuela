<?php

namespace Database\Factories;

use App\Models\Escuela;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Escuela>
 */
class EscuelaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'grade' => fake()->randomElement(['1-A', '2-B', '5-B']),
            'name' => fake()->Unique()->name(),
            'age' => fake()->numberBetween(10, 15),
            'phone' => fake()->phoneNumber(),
            'address' => fake()->address(),
        ];
    }
}
