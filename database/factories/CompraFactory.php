<?php

namespace Database\Factories;

use App\Models\Cliente;
use App\Models\Compra;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Compra>
 */
class CompraFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $subtotal = fake()->randomFloat(2, 50, 500);
        $frete = 15.00;

        return [
            'cliente_id' => Cliente::factory(),
            'forma_pagamento' => fake()->randomElement(['Cartão de crédito', 'Pix', 'Boleto Bancário', 'Nanacash']),
            'subtotal' => $subtotal,
            'frete' => $frete,
            'total' => $subtotal + $frete,
            'nome' => fake()->name(),
            'email' => fake()->safeEmail(),
            'telefone' => fake()->numerify('119########'),
            'cep' => fake()->numerify('#####-###'),
            'estado' => 'SP',
            'cidade' => 'São Paulo',
            'rua' => fake()->streetName(),
            'numero' => (string) fake()->buildingNumber(),
            'bairro' => 'Centro',
        ];
    }
}
