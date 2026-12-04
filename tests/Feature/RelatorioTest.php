<?php

use App\Models\Cliente;
use App\Models\Compra;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutVite();
    Storage::fake('local');
});

test('visitantes e clientes comuns não acessam os relatórios', function () {
    $this->get(route('adm.relatorios'))->assertRedirect(route('login'));

    $this->actingAs(Cliente::factory()->create())
        ->get(route('adm.relatorios.baixar', 'vendas'))
        ->assertRedirect(route('login'));
});

test('o administrador vê os relatórios com o total de vendas do período', function () {
    Compra::factory()->create(['nome' => 'Mariana Costa', 'total' => 100]);
    Compra::factory()->create(['total' => 50.5]);
    Compra::factory()->create(['total' => 999, 'created_at' => now()->subYears(2)]);

    $this->actingAs(Cliente::factory()->adm()->create())
        ->get(route('adm.relatorios', ['periodo' => 'mes', 'ver' => 'vendas']))
        ->assertOk()
        ->assertSee('Desempenho de vendas')
        ->assertSee('Estoque e inventário')
        ->assertSee('R$ 150,50')
        ->assertSee('Mariana Costa');
});

test('o filtro de tipo mostra só o relatório escolhido', function () {
    $this->actingAs(Cliente::factory()->adm()->create())
        ->get(route('adm.relatorios', ['tipo' => 'estoque']))
        ->assertOk()
        ->assertViewHas('relatorios', fn ($relatorios) => $relatorios->pluck('tipo')->all() === ['estoque']);
});

test('baixar gera um CSV com as vendas do período', function () {
    Compra::factory()->create(['nome' => 'Lucas Almeida', 'total' => 80]);

    $resposta = $this->actingAs(Cliente::factory()->adm()->create())
        ->get(route('adm.relatorios.baixar', ['tipo' => 'vendas', 'periodo' => 'mes']));

    $resposta->assertOk()
        ->assertDownload();

    expect($resposta->streamedContent())
        ->toContain('Pedido;Data;Cliente')
        ->toContain('Lucas Almeida')
        ->toContain('R$ 80,00');
});

test('salvar grava o relatório e ele aparece em Documentos', function () {
    $adm = Cliente::factory()->adm()->create();

    $this->actingAs($adm)
        ->from(route('adm.relatorios'))
        ->post(route('adm.relatorios.salvar', 'estoque'), ['periodo' => 'mes'])
        ->assertRedirect(route('adm.relatorios'))
        ->assertSessionHas('sucesso');

    $arquivos = Storage::disk('local')->files('relatorios');
    expect($arquivos)->toHaveCount(1);

    $this->actingAs($adm)
        ->get(route('adm.relatorios'))
        ->assertSee('Estoque e inventário · Este mês')
        ->assertViewHas('estatisticas', fn ($estatisticas) => $estatisticas['documentos'] === 1);

    $this->actingAs($adm)
        ->get(route('adm.relatorios.documento', basename($arquivos[0])))
        ->assertOk()
        ->assertDownload();
});

test('tipos e documentos inválidos retornam 404', function () {
    Storage::disk('local')->put('segredo.txt', 'nao pode baixar');
    $adm = Cliente::factory()->adm()->create();

    $this->actingAs($adm)->get(route('adm.relatorios.baixar', 'clientes'))->assertNotFound();
    $this->actingAs($adm)->post(route('adm.relatorios.salvar', 'clientes'))->assertNotFound();
    $this->actingAs($adm)->get(route('adm.relatorios.documento', 'segredo.txt'))->assertNotFound();
    $this->actingAs($adm)->get(route('adm.relatorios.documento', 'vendas_mes_20260101_000000.csv'))->assertNotFound();
});
