<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProdutoController extends Controller
{
    public function cadastrarProduto(Request $request): RedirectResponse
    {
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

        try {

            DB::beginTransaction();

            $produto = Produto::create([
                'nome_produto' => $dados['nome_produto'],
                'desc_produto' => $dados['desc_produto'],
                'categoria' => $dados['categoria'],
                'preco' => $dados['preco'],
                'estoque' => $dados['estoque'],
                'tamanho' => implode(',', $dados['tamanho']),
                'cor' => implode(',', $dados['cor']),
                'destaque' => $request->boolean('destaque'),
            ]);

            foreach ($request->file('imagens') as $index => $imagem) {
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

        } catch (\Throwable $erro) {

            DB::rollback();

            foreach ($caminhosSalvos as $caminho) {
                Storage::disk('public')->delete($caminho);
            }

            throw $erro;
        }
    }

    public function editar(Produto $produto): View
    {
        $produto->load('imagens');

        return view('cadastro_produtos', compact('produto'));
    }

    public function atualizar(Request $request, Produto $produto): RedirectResponse
    {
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

            'imagens' => 'nullable|array|max:5',
            'imagens.*' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:5120',
            'remover_imagens' => 'nullable|array',
            'remover_imagens.*' => 'integer',
        ]);

        // só remove imagens que pertencem a este produto
        $remover = $produto->imagens()
            ->whereIn('idimagem', $request->input('remover_imagens', []))
            ->get();

        $novas = $request->file('imagens', []);

        $total = $produto->imagens()->count() - $remover->count() + count($novas);

        if ($total < 1) {
            return back()->withInput()
                ->withErrors(['imagens' => 'O produto precisa ter pelo menos uma imagem.']);
        }

        if ($total > 5) {
            return back()->withInput()
                ->withErrors(['imagens' => 'O produto pode ter no máximo 5 imagens.']);
        }

        $caminhosNovos = [];
        $caminhosApagar = $remover->pluck('caminho')->all();

        try {

            DB::beginTransaction();

            $produto->update([
                'nome_produto' => $dados['nome_produto'],
                'desc_produto' => $dados['desc_produto'],
                'categoria' => $dados['categoria'],
                'preco' => $dados['preco'],
                'estoque' => $dados['estoque'],
                'tamanho' => implode(',', $dados['tamanho']),
                'cor' => implode(',', $dados['cor']),
                'destaque' => $request->boolean('destaque'),
            ]);

            foreach ($remover as $imagem) {
                $imagem->delete();
            }

            foreach ($novas as $imagem) {
                $caminho = $imagem->store('produtos', 'public');

                $caminhosNovos[] = $caminho;

                $produto->imagens()->create([
                    'caminho' => $caminho,
                    'principal' => false,
                ]);
            }

            // se a imagem principal foi removida, a mais antiga que sobrou assume
            if (! $produto->imagens()->where('principal', true)->exists()) {
                $produto->imagens()->orderBy('idimagem')->first()->update(['principal' => true]);
            }

            DB::commit();

        } catch (\Throwable $erro) {

            DB::rollBack();

            foreach ($caminhosNovos as $caminho) {
                Storage::disk('public')->delete($caminho);
            }

            throw $erro;
        }

        // os arquivos antigos só saem do disco depois que tudo foi salvo no banco
        foreach ($caminhosApagar as $caminho) {
            Storage::disk('public')->delete($caminho);
        }

        return redirect()
            ->route('adm.editarProduto', $produto)
            ->with('sucesso', 'Produto atualizado com sucesso!');
    }

    public function mostrar(Produto $produto): View
    {
        $produto->load('imagens');

        $recomendados = Produto::with('imagens')
            ->where('idproduto', '!=', $produto->idproduto)
            ->orderByDesc('idproduto')
            ->take(6)
            ->get();

        return view('tela_produto', compact('produto', 'recomendados'));
    }
}
