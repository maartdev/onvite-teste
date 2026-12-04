<?php

use App\Models\Cliente;
use App\Models\Deposito;
use App\Models\Sugestao;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutVite();
});

test('visitantes e clientes comuns não acessam a tela de aprovações', function () {
    $this->get(route('adm.aprovacoes'))->assertRedirect(route('login'));

    $this->actingAs(Cliente::factory()->create())
        ->get(route('adm.aprovacoes'))
        ->assertRedirect(route('login'));
});

test('o administrador vê as sugestões com estatísticas e apoios', function () {
    $pendente = Sugestao::factory()->create();
    $emAndamento = Sugestao::factory()->aprovada()->create();
    Sugestao::factory()->negada()->create();

    Deposito::create(['cliente_id' => Cliente::factory()->create()->id, 'sugestao_id' => $emAndamento->id, 'valor' => 20]);
    Deposito::create(['cliente_id' => Cliente::factory()->create()->id, 'sugestao_id' => $emAndamento->id, 'valor' => 20]);

    $this->actingAs(Cliente::factory()->adm()->create())
        ->get(route('adm.aprovacoes'))
        ->assertOk()
        ->assertViewHas('estatisticas', [
            'pendentes' => 1,
            'meta_atingida' => 0,
            'em_arrecadacao' => 1,
            'rejeitadas_mes' => 1,
        ])
        ->assertSee($pendente->pedido->titulo_ideia)
        ->assertSee($emAndamento->pedido->titulo_ideia)
        ->assertSee('2 / 10');
});

test('o filtro de status mostra apenas as sugestões correspondentes', function () {
    $pendente = Sugestao::factory()->create();
    $negada = Sugestao::factory()->negada()->create();

    $this->actingAs(Cliente::factory()->adm()->create())
        ->get(route('adm.aprovacoes', ['status' => 'negada']))
        ->assertOk()
        ->assertSee($negada->pedido->titulo_ideia)
        ->assertDontSee($pendente->pedido->titulo_ideia);
});

test('o administrador aprova uma sugestão pendente definindo meta e preço', function () {
    $sugestao = Sugestao::factory()->create();

    $this->actingAs(Cliente::factory()->adm()->create())
        ->from(route('adm.aprovacoes'))
        ->patch(route('adm.aprovacoes.aprovar', $sugestao), ['meta' => 20, 'preco' => 89.9])
        ->assertRedirect(route('adm.aprovacoes'))
        ->assertSessionHas('sucesso');

    $sugestao->refresh();

    expect($sugestao->status)->toBe('aprovada')
        ->and($sugestao->meta)->toBe(20)
        ->and((float) $sugestao->preco)->toBe(89.9)
        ->and($sugestao->data_publicacao)->not->toBeNull();
});

test('aprovar exige meta e preço', function () {
    $sugestao = Sugestao::factory()->create();

    $this->actingAs(Cliente::factory()->adm()->create())
        ->patch(route('adm.aprovacoes.aprovar', $sugestao), [])
        ->assertSessionHasErrors(['meta', 'preco']);

    expect($sugestao->refresh()->status)->toBe('pendente');
});

test('o administrador rejeita uma sugestão pendente', function () {
    $sugestao = Sugestao::factory()->create();

    $this->actingAs(Cliente::factory()->adm()->create())
        ->patch(route('adm.aprovacoes.rejeitar', $sugestao))
        ->assertSessionHas('sucesso');

    expect($sugestao->refresh()->status)->toBe('negada');
});

test('uma sugestão já avaliada não pode ser aprovada nem rejeitada de novo', function () {
    $sugestao = Sugestao::factory()->negada()->create();
    $adm = Cliente::factory()->adm()->create();

    $this->actingAs($adm)
        ->patch(route('adm.aprovacoes.aprovar', $sugestao), ['meta' => 10, 'preco' => 50])
        ->assertSessionHasErrors('aprovacao');

    $this->actingAs($adm)
        ->patch(route('adm.aprovacoes.rejeitar', $sugestao))
        ->assertSessionHasErrors('aprovacao');

    expect($sugestao->refresh()->status)->toBe('negada');
});
