<?php

namespace App\Http\Controllers;

use App\Models\Compra;
use App\Models\Sugestao;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PerfilController extends Controller
{
    public function mostrar(): View
    {
        $cliente = Auth::user();

        $compras = Compra::where('cliente_id', $cliente->id)
            ->with('itens.produto.imagens')
            ->latest()
            ->take(3)
            ->get()
            ->map(function (Compra $compra) {
                $primeiroItem = $compra->itens->first();
                $produto = $primeiroItem?->produto;
                $foto = $produto?->imagens->firstWhere('principal', true) ?? $produto?->imagens->first();
                $outrosItens = $compra->itens->count() - 1;

                return (object) [
                    'compra' => $compra,
                    'titulo' => ($primeiroItem->nome_produto ?? 'Compra').($outrosItens > 0 ? ' + '.$outrosItens : ''),
                    'imagem' => $foto?->caminho,
                    'status' => Str::of($compra->status)->replace('_', ' ')->ucfirst()->toString(),
                    'entregue' => $compra->status === 'entregue',
                ];
            });

        $projetosApoiados = Sugestao::whereHas('depositos', fn ($q) => $q->where('cliente_id', $cliente->id))
            ->with('pedido.cliente')
            ->withCount(['depositos as apoiantes_count' => fn ($q) => $q->select(DB::raw('count(distinct cliente_id)'))])
            ->latest()
            ->take(3)
            ->get();

        return view('perfil_cliente', [
            'cliente' => $cliente,
            'membroDesde' => $cliente->created_at?->locale(app()->getLocale())->translatedFormat('F \d\e Y'),
            'compras' => $compras,
            'projetosApoiados' => $projetosApoiados,
            // a carteira NanaCash ainda não existe no banco; quando existir, o saldo vem daqui
            'saldoNanacash' => 0,
        ]);
    }
}
