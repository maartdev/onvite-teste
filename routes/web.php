<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PedidoController;
use App\Http\Controllers\SugestaoController;

// Rotas da Navegação Principal -- Cabeçalho

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/projetos', function () {
    return view('projetos.index');
})->name('projetos');

// PEDIDOS

Route::get('/personalizacao', function() {
    return view('pedido');
})->name('personalizacao');

Route::post('/pedidos', [PedidoController::class, 'criar'])->name('pedidos.criar');

Route::get('/sobrenos', function() {
    return view('sobrenos');
})->name('sobrenos');

Route::post('/sugestoes/do-pedido', [SugestaoController::class, 'criarDoPedido'])
    ->name('sugestoes.criar-do-pedido');