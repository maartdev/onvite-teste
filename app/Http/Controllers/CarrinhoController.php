<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CarrinhoController extends Controller
{
    public function index(): View
    {
        return view('carrinho', $this->montarCarrinho());
    }

    public function pagamento(): View|RedirectResponse
    {
        $dados = $this->montarCarrinho();

        if (count($dados['itens']) === 0) {
            return redirect()->route('carrinho.index')
                ->withErrors(['estoque' => 'Seu carrinho está vazio.']);
        }

        // confere o estoque de novo antes de seguir para o pagamento,
        // somando as linhas do mesmo produto (tamanhos/cores diferentes)
        $porProduto = collect($dados['itens'])->groupBy(fn ($item) => $item->produto->idproduto);

        foreach ($porProduto as $itensDoProduto) {
            $produto = $itensDoProduto->first()->produto;

            if ($itensDoProduto->sum('quantidade') > $produto->estoque) {
                return redirect()->route('carrinho.index')->withErrors([
                    'estoque' => 'Só há '.$produto->estoque.' unidade(s) de "'.$produto->nome_produto.'" em estoque.',
                ]);
            }
        }

        $frete = config('produto.frete');

        return view('pagamentos', $dados + [
            'frete' => $frete,
            'totalGeral' => $dados['total'] + $frete,
        ]);
    }

    public function adicionar(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'produto_id' => 'required|exists:produtos,idproduto',
            'tamanho' => 'required|string',
            'cor' => 'nullable|string',
            'acao' => 'nullable|in:adicionar,comprar',
        ], [
            'tamanho.required' => 'Escolha um tamanho.',
        ]);

        $produto = Produto::findOrFail($dados['produto_id']);

        $tamanhos = array_filter(explode(',', (string) $produto->tamanho));
        $cores = array_filter(explode(',', (string) $produto->cor));
        $cor = $dados['cor'] ?? null;

        if (! in_array($dados['tamanho'], $tamanhos, true)) {
            return back()->withErrors(['tamanho' => 'Tamanho indisponível para este produto.']);
        }

        if (count($cores) > 0 && ! in_array($cor, $cores, true)) {
            return back()->withErrors(['cor' => 'Escolha uma cor']);
        }

        $chave = md5($produto->idproduto.'|'.$dados['tamanho'].'|'.$cor);

        $carrinho = session('carrinho', []);
        $quantidadeAtual = $carrinho[$chave]['quantidade'] ?? 0;

        if ($this->quantidadeDoProduto($carrinho, $produto->idproduto) + 1 > $produto->estoque) {
            return back()->withErrors([
                'estoque' => 'Estoque insuficiente. Disponível: '.$produto->estoque.'.',
            ]);
        }

        $carrinho[$chave] = [
            'produto_id' => $produto->idproduto,
            'tamanho' => $dados['tamanho'],
            'cor' => $cor,
            'quantidade' => $quantidadeAtual + 1,
        ];

        session(['carrinho' => $carrinho]);

        if (($dados['acao'] ?? 'adicionar') === 'comprar') {
            return redirect()->route('carrinho.index');
        }

        return back()->with('sucesso', 'Produto adicionado ao carrinho!');
    }

    public function atualizar(Request $request, string $chave): RedirectResponse
    {
        $dados = $request->validate([
            'quantidade' => 'required|integer|min:1|max:99',
        ]);

        $carrinho = session('carrinho', []);

        if (! isset($carrinho[$chave])) {
            return redirect()->route('carrinho.index');
        }

        $produto = Produto::find($carrinho[$chave]['produto_id']);

        if (! $produto) {
            unset($carrinho[$chave]);
            session(['carrinho' => $carrinho]);

            return redirect()->route('carrinho.index');
        }

        $quantidadeOutrasLinhas = $this->quantidadeDoProduto($carrinho, $produto->idproduto, $chave);

        if ($quantidadeOutrasLinhas + $dados['quantidade'] > $produto->estoque) {
            return redirect()->route('carrinho.index')->withErrors([
                'estoque' => 'Só há '.$produto->estoque.' unidade(s) de "'.$produto->nome_produto.'" em estoque.',
            ]);
        }

        $carrinho[$chave]['quantidade'] = $dados['quantidade'];
        session(['carrinho' => $carrinho]);

        return redirect()->route('carrinho.index');
    }

    public function remover(string $chave): RedirectResponse
    {
        $carrinho = session('carrinho', []);

        unset($carrinho[$chave]);
        session(['carrinho' => $carrinho]);

        return redirect()->route('carrinho.index')->with('sucesso', 'Item removido do carrinho.');
    }

    /**
     * Soma a quantidade de um produto em todas as linhas do carrinho
     * (o mesmo produto pode aparecer em tamanhos/cores diferentes).
     *
     * @param  array<string, array{produto_id: int, tamanho: string, cor: ?string, quantidade: int}>  $carrinho
     */
    private function quantidadeDoProduto(array $carrinho, int|string $produtoId, ?string $ignorarChave = null): int
    {
        return collect($carrinho)
            ->reject(fn ($item, $chave) => $chave === $ignorarChave)
            ->where('produto_id', $produtoId)
            ->sum('quantidade');
    }

    /**
     * Lê o carrinho da sessão e monta os itens com os dados atuais do banco.
     *
     * @return array{itens: array<int, object>, total: float|int, totalItens: int}
     */
    private function montarCarrinho(): array
    {
        $carrinho = session('carrinho', []);

        $produtos = Produto::with('imagens')
            ->whereIn('idproduto', collect($carrinho)->pluck('produto_id'))
            ->get()
            ->keyBy('idproduto');

        $itens = [];
        $carrinhoAtualizado = [];
        $total = 0;
        $totalItens = 0;

        foreach ($carrinho as $chave => $item) {
            $produto = $produtos->get($item['produto_id']);

            // produto apagado do banco: sai do carrinho
            if (! $produto) {
                continue;
            }

            $carrinhoAtualizado[$chave] = $item;

            $subtotal = $produto->preco * $item['quantidade'];
            $total += $subtotal;
            $totalItens += $item['quantidade'];

            $itens[] = (object) [
                'chave' => $chave,
                'produto' => $produto,
                'tamanho' => $item['tamanho'],
                'cor' => $item['cor'],
                'quantidade' => $item['quantidade'],
                'subtotal' => $subtotal,
            ];
        }

        session(['carrinho' => $carrinhoAtualizado]);

        return compact('itens', 'total', 'totalItens');
    }
}
