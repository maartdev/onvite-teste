<?php

namespace Database\Factories;

use App\Models\Pedido;
use App\Models\Sugestao;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Sugestao>
 */
class SugestaoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'pedido_id' => Pedido::factory(),
            'creditos' => fake()->randomFloat(2, 100, 1000),
            'status' => 'pendente',
        ];
    }

    public function aprovada(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'aprovada',
            'meta' => 10,
            'preco' => 80,
            'prazo' => now()->addDays(30),
        ]);
    }

    public function negada(): static
    {
        return $this->state(fn (array $attributes) => ['status' => 'negada']);
    }
}
