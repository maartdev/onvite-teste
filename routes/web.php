<?php

use App\Http\Controllers\ConexaoCadastro;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\SugestaoController;
use Illuminate\Support\Facades\Route;

// ===== Navegação principal (cabeçalho) =====

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/projetos', function () {
    return view('projetos.index');
})->name('projetos');

Route::get('/sobrenos', function () {
    return view('sobrenos');
})->name('sobrenos');

// ===== Pedidos e sugestões =====

Route::get('/personalizacao', function () {
    return view('pedido');
})->name('personalizacao');

Route::post('/pedidos', [PedidoController::class, 'criar'])->name('pedidos.criar');

Route::post('/sugestoes/do-pedido', [SugestaoController::class, 'criarDoPedido'])
    ->name('sugestoes.criar-do-pedido');

// ===== Login e cadastro =====

Route::get('/login', [ConexaoCadastro::class, 'login'])->name('login');
Route::post('/login', [ConexaoCadastro::class, 'entrar'])->name('login.entrar');
Route::post('/logout', [ConexaoCadastro::class, 'sair'])->name('logout');

Route::get('/cadastro', [ConexaoCadastro::class, 'pagCadastro'])->name('cadastro');
Route::post('/cadastro', [ConexaoCadastro::class, 'cadastrarCliente'])->name('cadastro.salvar');

// ===== Vitrine e administração =====

Route::get('/vitrine', [ConexaoCadastro::class, 'prodVitrine'])->name('vitrine');

Route::get('/dashboard', [ConexaoCadastro::class, 'dashboard'])->name('adm.dashboard');

Route::get('/produtos', [ConexaoCadastro::class, 'produtos'])->name('adm.produtos');

Route::get('/produto', [ConexaoCadastro::class, 'cadProduto'])->name('adm.cadProduto');
Route::post('/produto', [ProdutoController::class, 'cadastrarProduto'])->name('produtos.cadastrar');