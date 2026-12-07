<?php

namespace Database\Factories;

use App\Models\Corso;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Corso>
 */
class CorsoFactory extends Factory
{
    /**
     * Definisce i valori predefiniti per la
     * generazione dei corsi.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nome' => fake()->randomElement(['Yoga', 'Boxe', 'Pilates', 'Spinning', 'Zumba', 'CrossFit']),
            'istruttore' => fake()->name(),
            'giorno' => fake()->dateTimeBetween('+1 day', '+30 days')->format('Y-m-d'),
            'ora' => fake()->randomElement(['09:00:00', '15:00:00', '18:00:00']),
            'capienza' => fake()->numberBetween(10, 25),
        ];
    }
}
