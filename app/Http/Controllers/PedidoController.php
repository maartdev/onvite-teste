<?php

namespace App\Http\Controllers; // namespace - define onde sua classe está localizada

use App\Models\Pedido;
use Illuminate\Http\Request;

class PedidoController extends Controller
{
    public function criar(Request $request)
    {
        $dados = $request->validate([
            // 'cliente_id' => 'required|integer|exists:clientes,id',
            'titulo_ideia' => 'required|string|max:45',
            'gola' => 'required|string|in:gola_redonda,gola_v,gola_alta,gola_polo',
            'manga' => 'required|string|in:sem_manga,manga_curta,manga_longa',
            'cor' => 'required|string|in:preto,branco,cinza,bege,vermelho,azul,azul_marinho,verde,amarelo,rosa,roxo,marrom',
            'estilo' => 'required|string|in:casual,esportivo,social,alternativo,streetwear,minimalista',
            'estampa_img' => 'nullable|image|mimes:png,jpg,jpeg|max:5120', // 5120kb = 5mb
            'estampa_pos' => 'required_with:estampa_img|nullable|string|in:peito_central,peito_esquerdo,peito_direito,frontal_completa,costas_central,nuca,manga',
            'texto' => 'nullable|string|max:250',
            'qntd' => 'required|integer|min:1',
            'observacao' => 'required|string|max:250',

        ]);

        $caminho = null;
        if ($request->hasFile('estampa')) {
            $caminho = $request->file('estampa_img')->store('estampas', 'public');
        }

        $valor = Pedido::calcularValor(
            $dados['qntd'],
            $caminho !== null,
            filled($dados['texto'] ?? null)
        );

        $pedido = Pedido::create([
            'cliente_id' => auth()->id(), // TODO: trocar por auth()->id() quando o login existir
            'titulo_ideia' => $dados['titulo_ideia'],
            'gola' => $dados['gola'],
            'manga' => $dados['manga'],
            'cor' => $dados['cor'],
            'estilo' => $dados['estilo'],
            'estampa_img' => $caminho,
            'estampa_pos' => $caminho ? $dados['estampa_pos'] : null,
            'texto' => $dados['texto'] ?? null,
            'qntd' => $dados['qntd'],
            'observacao' => $dados['observacao'],
            'valor_pedido' => $valor,
        ]);

        return redirect()->back()->with('pedido_id', $pedido->id);
    }
}
