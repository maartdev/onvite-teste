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
            'categoria' => 'required|in:camisetas,jalecos,moletons,calcas,bones,acessorios',
            'preco' => 'required|numeric|min:0',
            'estoque' => 'required|integer|min:0',
            'tamanho' => 'required|array|min:1',
            'tamanho.*' => 'in:PP,P,M,G,GG,G1,G2,G3,Babylook',
            'cor' => 'required|array|min:1',
            'cor.*' => 'string|max:45',
            'destaque' => 'nullable|boolean',

            'imagens' => 'required|array|min:1|max:5',
            'imagens.*' => 'required|image|mimes:jpeg,jpg,png,webp|max:5120',
        ]);

        $caminhosSalvos = [];

        try{

            DB::beginTransaction();

            $produto = Produto::create([
                'nome_produto' => $dados['nome_produto'],
                'desc_produto' => $dados['desc_produto'],
                'categoria' => $dados['categoria'],
                'preco' => $dados['preco'],
                'estoque' => $dados['estoque'],
                'tamanho' => implode(',', $dados['tamanho']),
                'cor' => implode(',', $dados['cor']),
                'destaque' => $request->boolean('destaque')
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

    public function mostrar(Produto $produto){
        $produto->load('imagens');

        $recomendados = Produto::with('imagens')
            ->where('idproduto', '!=', $produto->idproduto)
            ->orderByDesc('idproduto')
            ->take(6)
            ->get();

        return view('tela_produto', compact('produto', 'recomendados'));
    }
}
