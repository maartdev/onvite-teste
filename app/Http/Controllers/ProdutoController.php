<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class ProdutoController extends Controller
{
    public function cadastrarProduto(Request $request){
        $dados = $request->validate([
            'nome_produto' => 'required|string|max:45',
            'desc_produto' => 'required|string',
            'preco' => 'required|numeric|min:0',
            'estoque' => 'required|integer|min:0',
            'tamanho' => 'required|string|max:5',
            'cor' => 'required|string|max:45',

            'imagens' => 'required|array|min:1|max:5',
            'imagens.*' => 'required|image|mimes:jpeg,jpg,png,webp|max:5120',
        ]);

        $caminhosSalvos = [];

        try{
            DB::beginTransaction();

            $produto = Produto::create([
                'nome_produto' => $dados['nome_produto'],
                'desc_produto' => $dados['desc_produto'],
                'preco' => $dados['preco'],
                'estoque' => $dados['estoque'],
                'tamanho' => $dados['tamanho'],
                'cor' => $dados['cor']
            ]);

            foreach ($request->file('imagens') as $index => $imagem){
                $caminho = $imagem->store('produtos', 'public');

                $caminhosSalvos[] = $caminho;

                $produto->imagens()->create([
                    'caminho' => $caminho,
                    'principal' => $index === 0,
                ]);
            }

            DB::commit();

            return redirect()
                ->route('adm.cadProduto')
                ->with('sucesso', 'Produto cadastrado com sucesso!');
        }catch(\Throwable $erro){
            DB::rollback();

            foreach ($caminhosSalvos as $caminho){
                Storage::disk('public')->delete($caminho);
            }

            throw $erro;
        }
    }
}
