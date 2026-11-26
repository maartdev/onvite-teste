<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Produto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class ConexaoCadastro extends Controller{

    public function vitrine(){
        return view('vitrine');
    }

    public function login(){
        return view('login');
    }

    public function pagCadastro(){
        return view('cadastro_cliente');
    }


    public function dashboard(){
        return view('dashboard');
    }

    public function produtos(){
        return view('produtos');
    }

    public function cadProduto(){
        return view('cadastro_produtos');
    }

    public function tela_produto(){

    }


    public function cadastrarCliente(Request $request){

        $request->merge([
        'cpf' => preg_replace('/\D/', '', $request->input('cpf', '')),
        'telefone' => preg_replace('/\D/', '', $request->input('telefone', '')),
        ]);

        $dados = $request->validate([
            'nome' => 'required|string|max:255',
            'email' => 'required|email|unique:clientes,email',
            'telefone' => 'required|digits_between:10,11',
            'cpf' => 'required|digits:11|unique:clientes,cpf',
            'senha' => 'required|string|min:8|confirmed',
        ]);

        Cliente::create([
            'nome' => $dados['nome'],
            'email' => $dados['email'],
            'telefone' => $dados['telefone'],
            'cpf' => $dados['cpf'],
            'senha' => Hash::make($dados['senha']),
        ]);

        return redirect('/')->with('Sucesso', 'Cadastro realizado com sucesso!!!');
    }

    public function entrar(Request $request){

        $dados = $request->validate([
            'email' => 'required|email',
            'senha' => 'Required|string'
        ]);

        if(Auth::attempt(['email' => $dados['email'], 'password' => $dados['senha']])){
            $request->session()->regenerate();

            $cliente = Auth::user();

            if ($cliente->adm === 'S'){
                return redirect()->route('adm.dashboard');
            }

            if ($cliente->adm === 'N'){
                return redirect()->route('vitrine');
            }
        }

        return back()
            ->withErrors(['email' => 'Email ou senha inválidos.'])
            ->onlyInput('email');

    }

    public function prodVitrine(){
        $produtos = Produto::with('imagens')
            ->orderByDesc('idproduto')
            ->take(8)
            ->get();

        return view('vitrine', compact('produtos'));
    }

    public function tela_pesquisa(Request $request){

        $termo = trim($request->query('pesquisa', ''));

        $produtos = Produto::with('imagens')
            ->when($termo !== '', function ($query) use ($termo){
                $query->where(function($pesquisa) use ($termo){
                    $pesquisa->where('nome_produto', 'like', "%{$termo}%")
                    ->orWhere('desc_produto', 'like', "%{$termo}%")
                    ->orWhere('cor', 'like', "%{$termo}%");
                });
            })
            ->orderByDesc('idproduto')
            ->paginate(8)
            ->withQueryString();

        return view('tela_pesquisa', compact('produtos', 'termo'));
    }

    public function sair(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

}

