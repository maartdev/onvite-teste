<?php

use App\Http\Controllers\AprovacaoController;
use App\Http\Controllers\CarrinhoController;
use App\Http\Controllers\CompraController;
use App\Http\Controllers\ConexaoCadastro;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\RelatorioController;
use App\Http\Controllers\SugestaoController;
use Illuminate\Support\Facades\Route;

// ===== Login e cadastro =====
Route::redirect('/', '/login');
Route::get('/home', function () {
    return view('home');
})->name('home');
Route::get('/login', [ConexaoCadastro::class, 'login'])->name('login');
Route::post('/login', [ConexaoCadastro::class, 'entrar'])->name('login.entrar');
Route::post('/logout', [ConexaoCadastro::class, 'sair'])->name('logout');
Route::get('/cadastro', [ConexaoCadastro::class, 'pagCadastro'])->name('cadastro');
Route::post('/cadastro', [ConexaoCadastro::class, 'cadastrarCliente'])->name('cadastro.salvar');

// ===== Vitrine e administração =====
Route::get('/vitrine', [ConexaoCadastro::class, 'prodVitrine'])->name('vitrine');
Route::get('/pesquisa', [ConexaoCadastro::class, 'tela_pesquisa'])->name('tela.pesquisa');
Route::get('/produto/{produto}', [ProdutoController::class, 'mostrar'])->name('produto.mostrar');

Route::middleware('adm')->group(function () {
    Route::get('/dashboard', [ConexaoCadastro::class, 'dashboard'])->name('adm.dashboard');
    Route::get('/produtos', [ConexaoCadastro::class, 'produtos'])->name('adm.produtos');
    Route::get('/produto', [ConexaoCadastro::class, 'cadProduto'])->name('adm.cadProduto');
    Route::post('/produto', [ProdutoController::class, 'cadastrarProduto'])->name('produtos.cadastrar');
    Route::get('/produtos/{produto}/editar', [ProdutoController::class, 'editar'])->name('adm.editarProduto');
    Route::put('/produtos/{produto}', [ProdutoController::class, 'atualizar'])->name('produtos.atualizar');

    Route::get('/aprovacoes', [AprovacaoController::class, 'index'])->name('adm.aprovacoes');
    Route::patch('/aprovacoes/{sugestao}/aprovar', [AprovacaoController::class, 'aprovar'])->name('adm.aprovacoes.aprovar');
    Route::patch('/aprovacoes/{sugestao}/rejeitar', [AprovacaoController::class, 'rejeitar'])->name('adm.aprovacoes.rejeitar');

    Route::get('/relatorios', [RelatorioController::class, 'index'])->name('adm.relatorios');
    Route::get('/relatorios/documentos/{arquivo}', [RelatorioController::class, 'documento'])->name('adm.relatorios.documento');
    Route::get('/relatorios/{tipo}/baixar', [RelatorioController::class, 'baixar'])->name('adm.relatorios.baixar');
    Route::post('/relatorios/{tipo}/salvar', [RelatorioController::class, 'salvar'])->name('adm.relatorios.salvar');
});

// ====Carrinho e pagamentos
Route::get('/carrinho', [CarrinhoController::class, 'index'])->name('carrinho.index');
Route::post('/carrinho', [CarrinhoController::class, 'adicionar'])->name('carrinho.adicionar');
Route::patch('/carrinho/{chave}', [CarrinhoController::class, 'atualizar'])->name('carrinho.atualizar');
Route::delete('/carrinho/{chave}', [CarrinhoController::class, 'remover'])->name('carrinho.remover');

Route::middleware('auth')->group(function () {
    Route::get('/pagamento', [CarrinhoController::class, 'pagamento'])->name('pagamento');
    Route::post('/pagamento', [CompraController::class, 'finalizar'])->name('compra.finalizar');
    Route::get('/compras/{compra}', [CompraController::class, 'mostrar'])->name('compra.mostrar');
    Route::get('/perfil', [PerfilController::class, 'mostrar'])->name('perfil');
});

Route::get('/projetos', [SugestaoController::class, 'vitrine'])->name('projetos');

Route::get('/sobrenos', function () {
    return view('sobrenos');
})->name('sobrenos');

// ===== Pedidos e sugestões =====

Route::get('/projetos/{id}', [SugestaoController::class, 'mostrar'])
    ->whereNumber('id')
    ->name('projetos.show');

Route::middleware('auth')->group(function () {
    Route::get('/personalizacao', function () {
        return view('pedido');
    })->name('personalizacao');

    Route::post('/pedidos', [PedidoController::class, 'criar'])->name('pedidos.criar');

    Route::post('/sugestoes/do-pedido', [SugestaoController::class, 'criarDoPedido'])
        ->name('sugestoes.criar-do-pedido');

    Route::get('/projetos/detalhe-teste', function () {
        return view('projetos.show');
    });

    Route::post('/sugestoes/{id}/curtir', [SugestaoController::class, 'curtirWeb'])
        ->name('sugestoes.curtir');

    Route::post('/sugestoes/{id}/apoiar', [SugestaoController::class, 'apoiarWeb'])
        ->name('sugestoes.apoiar');
});
