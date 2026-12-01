<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class Conexao_teste_Controller extends Controller{
    public function loginTeste(){
        return view('teste_login');
    }

    public function pagCadastro(){
        return view('cadastro_teste');
    }

    public function cadastrarCliente(Request $request){
        $dados = $request->validate([
            'nome' => 'required|string|max:255',
            'email' => 'required|email|unique:clientes,email',
            'senha' => 'required|string|min:8',
        ]);

        Cliente::create([
            'nome' => $dados['nome'],
            'email' => $dados['email'],
            'senha' => Hash::make($dados['senha']),
        ]);

        return redirect('/')->with('Sucesso', 'Cadastro realizado com sucesso!!!');
    }
}

