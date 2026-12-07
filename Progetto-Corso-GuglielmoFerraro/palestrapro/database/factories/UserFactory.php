<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * Memorizza l'hash della password utilizzata
     * per gli utenti di prova.
     */
    protected static ?string $password;

    /**
     * Definisce i valori predefiniti per la
     * generazione degli utenti.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
            'ruolo' => 'socio',
        ];
    }

    /**
     * Definisce uno stato della Factory per generare
     * utenti con il ruolo di amministratore.
     */
    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'ruolo' => 'admin',
        ]);
    }

    /**
     * Genera un utente con indirizzo email non verificato.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
