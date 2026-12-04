<?php

namespace Database\Factories;

use App\Models\Cliente;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends Factory<Cliente>
 */
class ClienteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nome' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'telefone' => fake()->numerify('119########'),
            'cpf' => fake()->unique()->numerify('###########'),
            'senha' => Hash::make('password'),
        ];
    }

    public function adm(): static
    {
        return $this->state(fn (array $attributes) => ['adm' => 'S']);
    }
}
