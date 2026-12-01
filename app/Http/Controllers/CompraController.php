<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Compra;
use App\Models\Produto;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CompraController extends Controller
{
    public function finalizar(Request $request)
    {
        $dados = $request->validate([
            'nome' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'telefone' => 'required|string|max:20',
            'cep' => ['required', 'regex:/^\d{5}-\d{3}$/'],
            'estado' => 'required|string|size:2',
            'cidade' => 'required|string|max:80',
            'rua' => 'required|string|max:120',
            'numero' => 'required|string|max:10',
            'complemento' => 'nullable|string|max:80',
            'bairro' => 'required|string|max:80',
            'pagamento' => ['required', Rule::in(['Cartão de crédito', 'Pix', 'Boleto Bancário', 'Nanacash'])],
        ]);

        $carrinho = session('carrinho', []);

        if (count($carrinho) === 0) {
            return redirect()->route('carrinho.index')
                ->withErrors(['estoque' => 'Seu carrinho está vazio.']);
        }

        try {
            $compra = DB::transaction(function () use ($dados, $carrinho) {
                $linhas = [];
                $subtotal = 0;

                foreach ($carrinho as $item) {
                    // trava o produto até o fim da transação, para não vender o mesmo estoque duas vezes
                    $produto = Produto::whereKey($item['produto_id'])->lockForUpdate()->first();

                    if (! $produto) {
                        throw ValidationException::withMessages([
                            'estoque' => 'Um dos produtos do carrinho não está mais disponível.',
                        ]);
                    }

                    if ($item['quantidade'] > $produto->estoque) {
                        throw ValidationException::withMessages([
                            'estoque' => 'Só há '.$produto->estoque.' unidade(s) de "'.$produto->nome_produto.'" em estoque.',
                        ]);
                    }

                    // o preço vem sempre do banco, nunca do navegador
                    $totalLinha = round($produto->preco * $item['quantidade'], 2);
                    $subtotal += $totalLinha;

                    $linhas[] = [
                        'produto' => $produto,
                        'dados' => [
                            'produto_id' => $produto->idproduto,
                            'nome_produto' => $produto->nome_produto,
                            'tamanho' => $item['tamanho'],
                            'cor' => $item['cor'],
                            'quantidade' => $item['quantidade'],
                            'preco_unitario' => $produto->preco,
                            'subtotal' => $totalLinha,
                        ],
                    ];
                }

                $frete = config('produto.frete');

                $compra = Compra::create(Arr::except($dados, ['pagamento']) + [
                    'cliente_id' => Auth::id(),
                    'forma_pagamento' => $dados['pagamento'],
                    'subtotal' => $subtotal,
                    'frete' => $frete,
                    'total' => $subtotal + $frete,
                ]);

                foreach ($linhas as $linha) {
                    $compra->itens()->create($linha['dados']);
                    $linha['produto']->decrement('estoque', $linha['dados']['quantidade']);
                }

                return $compra;
            });
        } catch (ValidationException $erro) {
            return redirect()->route('carrinho.index')->withErrors($erro->errors());
        }

        session()->forget('carrinho');

        return redirect()->route('compra.mostrar', $compra);
    }

    public function mostrar(Compra $compra)
    {
        // cada cliente só vê as próprias compras
        abort_if((int) $compra->cliente_id !== (int) Auth::id(), 403);

        $compra->load('itens');

        return view('confirmacao_pedido', compact('compra'));
    }
}
