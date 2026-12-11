<?php

namespace Database\Factories;

use App\Models\Logement;
use App\Models\User;
use App\Models\Ville;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Logement>
 */
class LogementFactory extends Factory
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
            'ville_id' => Ville::factory(),
            'titre' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'loyer' => fake()->numberBetween(250, 1200),
            'surface' => fake()->numberBetween(12, 120),
            'nombre_chambres' => fake()->numberBetween(1, 4),
            'disponible_le' => fake()->dateTimeBetween('now', '+3 months'),
            'meuble' => fake()->boolean(),
        ];
    }

    public function meuble(): static
    {
        return $this->state(fn (array $attributes) => [
            'meuble' => true,
        ]);
    }
}
