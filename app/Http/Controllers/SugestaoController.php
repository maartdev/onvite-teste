<?php

namespace App\Http\Controllers;

use App\Models\Curtida;
use App\Models\Deposito;
use App\Models\Pedido;
use App\Models\Sugestao;
use Illuminate\Http\Request;

class SugestaoController extends Controller
{
    public function criar(Request $request) // Criar no fluxo API (MVP)
    {
        $dados = $request->validate([
            'pedido_id' => 'required|integer|exists:pedidos,id',
            'valor_pedido' => 'required|numeric',
        ]);

        $sugestao = Sugestao::criarComCreditos($dados['pedido_id'], $dados['valor_pedido']);

        return response()->json($sugestao, 201);
    }

    public function criarDoPedido(Request $request) // Criar no Fluxo WEB
    {
        $dados = $request->validate([
            'pedido_id' => 'required|integer|exists:pedidos,id',
        ]);

        if (! $request->boolean('disponivel')) {
            return redirect()->route('personalizacao');
        }

        $pedido = Pedido::findOrFail($dados['pedido_id']);

        abort_if((int) $pedido->cliente_id !== (int) auth()->id(), 403);

        if (Sugestao::where('pedido_id', $pedido->id)->exists()) {
            return redirect()->route('personalizacao');
        }

        Sugestao::criarComCreditos($pedido->id, $pedido->valor_pedido);

        return redirect()->route('personalizacao')
            ->with('sucesso', 'Ideia enviada para análise!');
    }

    public function aprovar(Request $request, int $id)
    {
        $sugestao = Sugestao::findOrFail($id);

        if ($sugestao->status != 'pendente') {
            return response()->json(['erro' => 'Sugestão já foi avaliada'], 409);
        }

        $dados = $request->validate([
            'meta' => 'required|integer',
            'preco' => 'required|numeric',
        ]);

        $sugestao->meta = $dados['meta'];
        $sugestao->preco = $dados['preco'];
        $sugestao->status = 'aprovada';
        $sugestao->prazo = now()->addDays(30);
        $sugestao->data_publicacao = now();
        $sugestao->save();

        return response()->json($sugestao, 200);
    }

    public function negar(int $id)
    {
        $sugestao = Sugestao::findOrFail($id);

        if ($sugestao->status != 'pendente') {
            return response()->json(['erro' => 'Sugestão já foi avaliada'], 409);
        }

        $sugestao->status = 'negada';
        $sugestao->save();

        return response()->json($sugestao, 200);
    }

    public function listarSugestoes(string $status)
    {
        $sugestoes = Sugestao::where('status', $status)->orderBy('data_publicacao', 'desc')->get();

        return response()->json($sugestoes, 200);

    }

    public function curtida(Request $request, int $id)
    {
        $sugestao = Sugestao::findOrFail($id);
        $sugestaoId = $sugestao->id;

        $dados = $request->validate([
            'cliente_id' => 'required|integer|exists:clientes,id',
        ]);
        $clienteId = $dados['cliente_id'];

        $curtida = Curtida::where('cliente_id', $clienteId)->where('sugestao_id', $sugestaoId)->first();

        if ($curtida != null) {
            $curtida->delete();

            return response()->json(['mensagem' => 'sugestão descurtida'], 200);

        } else {
            Curtida::create([
                'cliente_id' => $clienteId,
                'sugestao_id' => $sugestaoId,
            ]);

            return response()->json(['mensagem' => 'sugestão curtida'], 200);
        }
    }

    public function ranking()
    {
        $sugestoes = Sugestao::where('status', 'aprovada')->withCount('curtidas')->orderBy('curtidas_count', 'desc')->get();

        return response()->json($sugestoes, 200);
    }

    public function depositar(Request $request, int $id)
    {
        $sugestao = Sugestao::findOrFail($id);

        if ($sugestao->status != 'aprovada') {
            return response()->json(['erro' => 'Sugestão não foi aprovada'], 422);
        }

        $dados = $request->validate([
            'cliente_id' => 'required|integer|exists:clientes,id',
            'valor' => 'required|numeric',
        ]);

        if ($dados['valor'] < ($sugestao->preco * 0.20)) {
            return response()->json(['erro' => 'Valor não atende os requisitos'], 422);
        } else {
            Deposito::create([
                'cliente_id' => $dados['cliente_id'],
                'sugestao_id' => $sugestao->id,
                'valor' => $dados['valor'],
            ]);

            $disponivel = $sugestao->liberarMeta();

            return response()->json(['mensagem' => 'valor depositado', 'disponibilidade' => $disponivel], 201);
        }
    }
    
    public function vitrine(Request $request)
    {
        $status = $request->input('status', []);
        $meta = $request->input('meta', []);
        $ordenar = $request->input('ordenar', 'relevantes');

        $query = Sugestao::where('status', 'aprovada')
            ->with('pedido.cliente')
            ->withCount('curtidas');

        if (in_array('aprovada', $status) && ! in_array('andamento', $status))
            {
                $query->whereNotNull('liberada_em');
            }
        
        if (in_array('andamento', $status) && ! in_array('aprovada', $status))
            {
                $query->whereNull('liberada_em');
            }

        $projetos = $query->get();

        if (! empty($meta))
            {
                $projetos = $projetos->filter(function ($projeto) use ($meta)
                {
                    $p = $projeto->percentualMeta();

                    foreach ($meta as $faixa) {
                        if ($faixa === '0-25' && $p < 25)   return true;
                        if ($faixa === '25-50' && $p >= 25 && $p < 50)  return true;
                        if ($faixa === '50-75' && $p >= 50 && $p < 75)  return true;
                        if ($faixa === '75-100' && $p >= 75 && $p <= 100)   return true;
                        if ($faixa === '100+' && $p > 100)  return true;
                    }

                    return false;
                });
            }

        if ($ordenar === 'recentes')
            {
                $projetos = $projetos->sortByDesc('data_publicacao');
            } elseif ($ordenar === 'antigos') {
                $projetos = $projetos->sortBy('data_publicacao');
            } else {
                $projetos = $projetos->sortByDesc('curtidas_count');
            }

        $minhasCurtidas = auth()->check()
        ? Curtida::where('cliente_id', auth()->id())->pluck('sugestao_id')->all()
        : [];
        return view('projetos.index', compact('projetos', 'status', 'meta', 'ordenar', 'minhasCurtidas'));
    }


    public function curtirWeb(int $id)
{
    $sugestao = Sugestao::findOrFail($id);

    $curtida = Curtida::where('cliente_id', auth()->id())
        ->where('sugestao_id', $sugestao->id)
        ->first();

    if ($curtida) {
        $curtida->delete();
    } else {
        Curtida::create([
            'cliente_id' => auth()->id(),
            'sugestao_id' => $sugestao->id,
        ]);
    }

    return redirect()->back();
}

public function mostrar(int $id)
{
    $sugestao = Sugestao::with(['pedido.cliente', 'curtidas'])
        ->withCount('curtidas')
        ->findOrFail($id);

    $curtido = auth()->check()
        ? Curtida::where('cliente_id', auth()->id())
            ->where('sugestao_id', $sugestao->id)
            ->exists()
        : false;

    $valorMinimoApoio = round((float) $sugestao->preco * 0.20, 2);

    return view('projetos.show', compact('sugestao', 'curtido', 'valorMinimoApoio'));
}

public function apoiarWeb(Request $request, int $id)
{
    $sugestao = Sugestao::findOrFail($id);

    if ($sugestao->status !== 'aprovada') {
        return back()->withErrors(['valor' => 'Esta sugestão ainda não está aberta para apoio.']);
    }

    if ($sugestao->prazo && now()->greaterThan($sugestao->prazo)) {
        return back()->withErrors(['valor' => 'O prazo para apoiar este projeto já encerrou.']);
    }

    $minimo = round((float) $sugestao->preco * 0.20, 2);

    $dados = $request->validate([
        'valor' => ['required', 'numeric', 'min:' . $minimo],
    ], [
        'valor.required' => 'Informe o valor do seu apoio.',
        'valor.numeric' => 'O valor precisa ser um número válido.',
        'valor.min' => 'O apoio mínimo é de R$ ' . number_format($minimo, 2, ',', '.') . ' (20% do valor do produto).',
    ]);

    Deposito::create([
        'cliente_id' => auth()->id(),
        'sugestao_id' => $sugestao->id,
        'valor' => round((float) $dados['valor'], 2),
    ]);

    $liberada = $sugestao->liberarMeta();

    $mensagem = $liberada
        ? 'Apoio registrado! A meta do projeto foi atingida e ele está liberado para virar produto da loja (com desconto para quem apoiou).'
        : 'Apoio registrado com sucesso! Se a meta não for atingida até o prazo, o projeto não vira produto e seu reembolso será feito em NanaCash.';

    return back()->with('sucesso', $mensagem);
}

}
