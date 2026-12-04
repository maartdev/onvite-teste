<?php

namespace Database\Factories;

use App\Models\Cliente;
use App\Models\Pedido;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pedido>
 */
class PedidoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $quantidade = fake()->numberBetween(1, 50);

        return [
            'cliente_id' => Cliente::factory(),
            'titulo_ideia' => fake()->words(3, true),
            'gola' => 'gola_redonda',
            'manga' => 'manga_curta',
            'cor' => 'preto',
            'estilo' => fake()->randomElement(['casual', 'esportivo', 'social', 'alternativo', 'streetwear', 'minimalista']),
            'qntd' => $quantidade,
            'observacao' => fake()->sentence(),
            'valor_pedido' => Pedido::calcularValor($quantidade, false, false),
        ];
    }
}
