<?php

use App\Models\Cliente;
use App\Models\Compra;
use App\Models\Deposito;
use App\Models\Sugestao;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutVite();
});

test('visitantes são levados para o login', function () {
    $this->get(route('perfil'))->assertRedirect(route('login'));
});

test('o cliente vê os próprios dados, compras e projetos apoiados', function () {
    $cliente = Cliente::factory()->create([
        'nome' => 'Mariana Costa',
        'email' => 'mariana@example.com',
        'created_at' => '2024-03-10 10:00:00',
    ]);

    $compra = Compra::factory()->create(['cliente_id' => $cliente->id]);
    $compra->itens()->create([
        'nome_produto' => 'Camiseta Origem',
        'tamanho' => 'M',
        'quantidade' => 2,
        'preco_unitario' => 50,
        'subtotal' => 100,
    ]);

    $projeto = Sugestao::factory()->aprovada()->create();
    Deposito::create(['cliente_id' => $cliente->id, 'sugestao_id' => $projeto->id, 'valor' => 20]);

    $this->actingAs($cliente)
        ->get(route('perfil'))
        ->assertOk()
        ->assertSee('Mariana Costa')
        ->assertSee('mariana@example.com')
        ->assertSee('Membro desde março de 2024')
        ->assertSee('Camiseta Origem')
        ->assertSee('Pedido #'.$compra->id)
        ->assertSee($projeto->pedido->titulo_ideia)
        ->assertSee('10% da meta');
});

test('o perfil não mostra compras de outros clientes', function () {
    $outraCompra = Compra::factory()->create();
    $outraCompra->itens()->create([
        'nome_produto' => 'Moletom de outra pessoa',
        'tamanho' => 'G',
        'quantidade' => 1,
        'preco_unitario' => 150,
        'subtotal' => 150,
    ]);

    $this->actingAs(Cliente::factory()->create())
        ->get(route('perfil'))
        ->assertOk()
        ->assertDontSee('Moletom de outra pessoa')
        ->assertSee('Você ainda não fez nenhuma compra.')
        ->assertSee('Você ainda não apoiou nenhum projeto.');
});
