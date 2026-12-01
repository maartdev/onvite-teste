<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use Illuminate\Http\Request;

class CarrinhoController extends Controller{

public function index(){
    return view('carrinho', $this->montarCarrinho());
}

public function pagamento(){
    $dados = $this->montarCarrinho();

    if (count($dados['itens']) === 0){
        return redirect()->route('carrinho.index')
            ->withErrors(['estoque' => 'Seu carrinho está vazio.']);
    }

    // confere o estoque de novo antes de seguir para o pagamento
    foreach ($dados['itens'] as $item){
        if ($item->quantidade > $item->produto->estoque){
            return redirect()->route('carrinho.index')->withErrors([
                'estoque' => 'Só há '.$item->produto->estoque.' unidade(s) de "'.$item->produto->nome_produto.'" em estoque.',
            ]);
        }
    }

    $frete = config('produto.frete');

    return view('pagamentos', $dados + [
        'frete' => $frete,
        'totalGeral' => $dados['total'] + $frete,
    ]);
}

// Lê o carrinho da sessão e monta os itens com os dados atuais do banco.
private function montarCarrinho(): array{
    $carrinho = session('carrinho', []);

    $produtos = Produto::with('imagens')
        ->whereIn('idproduto', collect($carrinho)->pluck('produto_id'))
        ->get()
        ->keyBy('idproduto');

    $itens = [];
    $carrinhoAtualizado = [];
    $total = 0;
    $totalItens = 0;

    foreach ($carrinho as $chave => $item){
        $produto = $produtos->get($item['produto_id']);

        // produto apagado do banco: sai do carrinho
        if (! $produto){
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

    public function adicionar(Request $request){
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

        if (! in_array($dados['tamanho'], $tamanhos, true)){
            return back()->withErrors(['tamanho' => 'Tamanho indisponível para este produto.']);
        }

        if (count($cores) > 0 && ! in_array($cor, $cores, true)){
            return back()->withErrors(['cor' => 'Escolha uma cor']);
        }

        $chave = md5($produto->idproduto.'|'.$dados['tamanho'].'|'.$cor);

        $carrinho = session('carrinho', []);
        $quantidadeAtual = $carrinho[$chave]['quantidade'] ?? 0;

        if ($quantidadeAtual + 1 > $produto->estoque){
            return back()->withErrors([
                'estoque' => 'Estoque insuficiente. Disponível: '.$produto->estoque.'.',
            ]);
        }

        $carrinho[$chave] = [
            'produto_id' => $produto->idproduto,
            'tamanho' => $dados['tamanho'],
            'cor' => $cor,
            'quantidade' => $quantidadeAtual + 1
        ];

        session(['carrinho' => $carrinho]);

        if (($dados['acao'] ?? 'adicionar') === 'comprar'){
            return redirect()->route('carrinho.index');
        }

        return back()->with('sucesso', 'Produto adicionado ao carrinho!');
    }

    public function atualizar(Request $request, string $chave){
        $dados = $request->validate([
            'quantidade' => 'required|integer|min:1|max:99'
        ]);

        $carrinho = session('carrinho', []);

        if (! isset($carrinho[$chave])){
            return redirect()->route('carrinho.index');
        }

        $produto = Produto::find($carrinho[$chave]['produto_id']);

        if (! $produto){
            unset($carrinho[$chave]);
            session(['carrinho'=>$carrinho]);

            return redirect()->route('carrinho.index');
        }

        if ($dados['quantidade'] > $produto->estoque){
            return redirect()->route('carrinho.index')->withErrors([
                'estoque' => 'Só há '.$produto->estoque.' unidade(s) de "'.$produto->nome_produto.'" em estoque.'
            ]);
        }

        $carrinho[$chave]['quantidade'] = $dados['quantidade'];
        session(['carrinho'=>$carrinho]);

        return redirect()->route('carrinho.index');
    }

    public function remover(string $chave){
        $carrinho = session('carrinho', []);

        unset($carrinho[$chave]);
        session(['carrinho'=>$carrinho]);

        return redirect()->route('carrinho.index')->with('sucesso', 'Item removido do carrinho.');
    }
}
