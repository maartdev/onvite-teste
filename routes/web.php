<?php

use App\Http\Controllers\ConexaoCadastro;
use App\Http\Controllers\ProdutoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');
Route::get('/login', [ConexaoCadastro::class, 'login'])->name('login');
Route::post('/login', [ConexaoCadastro::class, 'entrar'])->name('login.entrar');
Route::post('/logout', [ConexaoCadastro::class, 'sair'])->name('logout');


Route::get('/vitrine', [ConexaoCadastro::class, 'prodVitrine'])->name('vitrine');

Route::get('/dashboard', [ConexaoCadastro::class, 'dashboard'])->name('adm.dashboard');

Route::get('/produtos', [ConexaoCadastro::class, 'produtos'])->name('adm.produtos');

Route::get('/produto', [ConexaoCadastro::class, 'cadProduto'])->name('adm.cadProduto');

Route::post('/produto', [Produtocontroller::class, 'cadastrarProduto'])->name('produtos.cadastrar');


Route::get('/cadastro', [ConexaoCadastro::class, 'pagCadastro'])->name('cadastro');
Route::post('/cadastro', [ConexaoCadastro::class, 'cadastrarCliente'])->name('cadastro.salvar');



