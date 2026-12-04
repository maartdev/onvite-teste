<?php

namespace App\Http\Controllers;

use App\Models\Sugestao;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AprovacaoController extends Controller
{
    /**
     * Valores aceitos no filtro de status da tela.
     */
    private const STATUS = ['pendente', 'andamento', 'meta', 'negada'];

    public function index(Request $request): View
    {
        $busca = $request->query('busca');
        $busca = is_string($busca) ? trim($busca) : '';

        $estilo = $request->query('estilo');
        $estilo = is_string($estilo) ? $estilo : '';

        $status = $request->query('status');
        $status = in_array($status, self::STATUS, true) ? $status : '';

        $estatisticas = [
            'pendentes' => Sugestao::where('status', 'pendente')->count(),
            'meta_atingida' => Sugestao::where('status', 'aprovada')->whereNotNull('liberada_em')->count(),
            'em_arrecadacao' => Sugestao::where('status', 'aprovada')->whereNull('liberada_em')->count(),
            'rejeitadas_mes' => Sugestao::where('status', 'negada')
                ->where('updated_at', '>=', now()->startOfMonth())
                ->count(),
        ];

        $sugestoes = Sugestao::query()
            ->with('pedido.cliente')
            ->withCount(['depositos as apoiantes_count' => fn ($q) => $q->select(DB::raw('count(distinct cliente_id)'))])
            ->when($busca !== '', fn (Builder $q) => $q->whereHas('pedido', function (Builder $pedido) use ($busca) {
                $pedido->where('titulo_ideia', 'like', "%{$busca}%")
                    ->orWhereHas('cliente', fn (Builder $cliente) => $cliente->where('nome', 'like', "%{$busca}%"));
            }))
            ->when($estilo !== '', fn (Builder $q) => $q->whereHas('pedido', fn (Builder $pedido) => $pedido->where('estilo', $estilo)))
            ->when($status === 'pendente', fn (Builder $q) => $q->where('status', 'pendente'))
            ->when($status === 'andamento', fn (Builder $q) => $q->where('status', 'aprovada')->whereNull('liberada_em'))
            ->when($status === 'meta', fn (Builder $q) => $q->where('status', 'aprovada')->whereNotNull('liberada_em'))
            ->when($status === 'negada', fn (Builder $q) => $q->where('status', 'negada'))
            ->orderByRaw("case when status = 'pendente' then 0 else 1 end")
            ->latest()
            ->paginate(5)
            ->withQueryString();

        return view('aprovacoes', compact('estatisticas', 'sugestoes', 'busca', 'estilo', 'status'));
    }

    public function aprovar(Request $request, Sugestao $sugestao): RedirectResponse
    {
        if ($sugestao->status !== 'pendente') {
            return back()->withErrors(['aprovacao' => 'Esta sugestão já foi avaliada.']);
        }

        $dados = $request->validate([
            'meta' => 'required|integer|min:1',
            'preco' => 'required|numeric|min:0.01',
        ], [
            'meta.required' => 'Informe a meta de apoiadores para aprovar.',
            'preco.required' => 'Informe o preço para aprovar.',
        ]);

        $sugestao->aprovar((int) $dados['meta'], (float) $dados['preco']);

        return back()->with('sucesso', 'Sugestão aprovada e publicada em Projetos.');
    }

    public function rejeitar(Sugestao $sugestao): RedirectResponse
    {
        if ($sugestao->status !== 'pendente') {
            return back()->withErrors(['aprovacao' => 'Esta sugestão já foi avaliada.']);
        }

        $sugestao->negar();

        return back()->with('sucesso', 'Sugestão rejeitada.');
    }
}
