<?php

namespace App\Http\Controllers;

use App\Models\Compra;
use App\Models\CompraItem;
use App\Models\Produto;
use App\Models\Sugestao;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RelatorioController extends Controller
{
    /**
     * Relatórios disponíveis: tipo => [nome exibido, rótulo do tipo].
     *
     * @var array<string, array{0: string, 1: string}>
     */
    private const TIPOS = [
        'vendas' => ['Desempenho de vendas', 'Vendas'],
        'produtos' => ['Produtos vendidos', 'Produtos'],
        'estoque' => ['Estoque e inventário', 'Estoque'],
        'aprovacoes' => ['Aprovações da comunidade', 'Aprovações'],
    ];

    /**
     * @var array<string, string>
     */
    private const PERIODOS = [
        'hoje' => 'Hoje',
        'semana' => 'Esta semana',
        'mes' => 'Este mês',
        'ano' => 'Este ano',
    ];

    private const PASTA = 'relatorios';

    public function index(Request $request): View
    {
        $periodo = $this->periodoDaRequisicao($request);
        [$inicio, $fim] = $this->intervalo($periodo);

        $busca = $request->query('busca');
        $busca = is_string($busca) ? trim($busca) : '';

        $tipo = $request->query('tipo');
        $tipo = is_string($tipo) && isset(self::TIPOS[$tipo]) ? $tipo : '';

        $relatorios = collect(self::TIPOS)
            ->map(function (array $info, string $chave) use ($inicio, $fim) {
                $dados = $this->montar($chave, $inicio, $fim);

                return (object) [
                    'tipo' => $chave,
                    'nome' => $info[0],
                    'rotulo' => $info[1],
                    'periodo' => $chave === 'estoque' ? 'Posição atual' : $inicio->format('d/m/Y').' – '.$fim->format('d/m/Y'),
                    'total_linhas' => count($dados['linhas']),
                    'atualizado_em' => $this->dataAmigavel($dados['atualizado_em']),
                ];
            })
            ->when($tipo !== '', fn (Collection $lista) => $lista->where('tipo', $tipo))
            ->when($busca !== '', fn (Collection $lista) => $lista->filter(
                fn (object $relatorio) => Str::contains($relatorio->nome.' '.$relatorio->rotulo, $busca, ignoreCase: true)
            ))
            ->values();

        $visualizar = $request->query('ver');
        $previa = is_string($visualizar) && isset(self::TIPOS[$visualizar])
            ? ['tipo' => $visualizar, 'nome' => self::TIPOS[$visualizar][0]] + $this->montar($visualizar, $inicio, $fim)
            : null;

        $documentos = $this->documentosSalvos();

        return view('relatorios', [
            'periodo' => $periodo,
            'periodos' => self::PERIODOS,
            'tipo' => $tipo,
            'tipos' => collect(self::TIPOS)->map(fn (array $info) => $info[1])->all(),
            'busca' => $busca,
            'relatorios' => $relatorios,
            'previa' => $previa,
            'documentos' => $documentos,
            'estatisticas' => $this->estatisticas($periodo, $inicio, $fim, $documentos),
        ]);
    }

    public function baixar(Request $request, string $tipo): StreamedResponse
    {
        abort_unless(isset(self::TIPOS[$tipo]), 404);

        $periodo = $this->periodoDaRequisicao($request);
        [$inicio, $fim] = $this->intervalo($periodo);
        $csv = $this->gerarCsv($this->montar($tipo, $inicio, $fim));

        return response()->streamDownload(
            fn () => print ($csv),
            $this->nomeDoArquivo($tipo, $periodo),
            ['Content-Type' => 'text/csv; charset=UTF-8'],
        );
    }

    public function salvar(Request $request, string $tipo): RedirectResponse
    {
        abort_unless(isset(self::TIPOS[$tipo]), 404);

        $periodo = $this->periodoDaRequisicao($request);
        [$inicio, $fim] = $this->intervalo($periodo);

        Storage::disk('local')->put(
            self::PASTA.'/'.$this->nomeDoArquivo($tipo, $periodo),
            $this->gerarCsv($this->montar($tipo, $inicio, $fim)),
        );

        return back()->with('sucesso', 'Relatório salvo em Documentos.');
    }

    public function documento(string $arquivo): StreamedResponse
    {
        $caminho = self::PASTA.'/'.$arquivo;

        abort_unless($this->nomeDeArquivoValido($arquivo) && Storage::disk('local')->exists($caminho), 404);

        return Storage::disk('local')->download($caminho);
    }

    /**
     * Monta as colunas e linhas de um relatório no intervalo informado.
     *
     * @return array{colunas: array<int, string>, linhas: array<int, array<int, string|int>>, atualizado_em: ?Carbon}
     */
    private function montar(string $tipo, Carbon $inicio, Carbon $fim): array
    {
        return match ($tipo) {
            'vendas' => $this->relatorioDeVendas($inicio, $fim),
            'produtos' => $this->relatorioDeProdutos($inicio, $fim),
            'estoque' => $this->relatorioDeEstoque(),
            'aprovacoes' => $this->relatorioDeAprovacoes($inicio, $fim),
        };
    }

    /**
     * @return array{colunas: array<int, string>, linhas: array<int, array<int, string|int>>, atualizado_em: ?Carbon}
     */
    private function relatorioDeVendas(Carbon $inicio, Carbon $fim): array
    {
        $compras = Compra::whereBetween('created_at', [$inicio, $fim])
            ->withSum('itens', 'quantidade')
            ->latest()
            ->get();

        return [
            'colunas' => ['Pedido', 'Data', 'Cliente', 'Pagamento', 'Itens', 'Subtotal', 'Frete', 'Total'],
            'linhas' => $compras->map(fn (Compra $compra) => [
                '#'.$compra->id,
                $compra->created_at->format('d/m/Y H:i'),
                $compra->nome,
                $compra->forma_pagamento,
                (int) $compra->itens_sum_quantidade,
                $this->dinheiro($compra->subtotal),
                $this->dinheiro($compra->frete),
                $this->dinheiro($compra->total),
            ])->all(),
            'atualizado_em' => $compras->max('updated_at'),
        ];
    }

    /**
     * @return array{colunas: array<int, string>, linhas: array<int, array<int, string|int>>, atualizado_em: ?Carbon}
     */
    private function relatorioDeProdutos(Carbon $inicio, Carbon $fim): array
    {
        $vendidos = CompraItem::whereBetween('created_at', [$inicio, $fim])
            ->select('nome_produto', DB::raw('sum(quantidade) as unidades'), DB::raw('sum(subtotal) as receita'), DB::raw('max(updated_at) as atualizado'))
            ->groupBy('produto_id', 'nome_produto')
            ->orderByDesc('unidades')
            ->get();

        $ultimaAtualizacao = $vendidos->max('atualizado');

        return [
            'colunas' => ['Produto', 'Unidades vendidas', 'Receita'],
            'linhas' => $vendidos->map(fn (CompraItem $item) => [
                $item->nome_produto,
                (int) $item->unidades,
                $this->dinheiro($item->receita),
            ])->all(),
            'atualizado_em' => $ultimaAtualizacao ? Carbon::parse($ultimaAtualizacao) : null,
        ];
    }

    /**
     * @return array{colunas: array<int, string>, linhas: array<int, array<int, string|int>>, atualizado_em: ?Carbon}
     */
    private function relatorioDeEstoque(): array
    {
        $produtos = Produto::orderBy('estoque')->orderBy('nome_produto')->get();

        return [
            'colunas' => ['Produto', 'Categoria', 'Preço', 'Estoque', 'Situação'],
            'linhas' => $produtos->map(fn (Produto $produto) => [
                $produto->nome_produto,
                config('produto.categorias.'.$produto->categoria, $produto->categoria ?? '—'),
                $this->dinheiro($produto->preco),
                (int) $produto->estoque,
                match (true) {
                    $produto->estoque <= 0 => 'Sem estoque',
                    $produto->estoque <= 3 => 'Estoque baixo',
                    default => 'Normal',
                },
            ])->all(),
            'atualizado_em' => $produtos->max('updated_at'),
        ];
    }

    /**
     * @return array{colunas: array<int, string>, linhas: array<int, array<int, string|int>>, atualizado_em: ?Carbon}
     */
    private function relatorioDeAprovacoes(Carbon $inicio, Carbon $fim): array
    {
        $sugestoes = Sugestao::whereBetween('created_at', [$inicio, $fim])
            ->with('pedido.cliente')
            ->withCount(['depositos as apoiantes_count' => fn ($q) => $q->select(DB::raw('count(distinct cliente_id)'))])
            ->latest()
            ->get();

        return [
            'colunas' => ['Sugestão', 'Ideia', 'Cliente', 'Status', 'Meta', 'Apoios', 'Criada em'],
            'linhas' => $sugestoes->map(fn (Sugestao $sugestao) => [
                '#'.$sugestao->id,
                $sugestao->pedido?->titulo_ideia ?? '—',
                $sugestao->pedido?->cliente?->nome ?? '—',
                match (true) {
                    $sugestao->status === 'pendente' => 'Pendente',
                    $sugestao->status === 'negada' => 'Rejeitada',
                    $sugestao->liberada_em !== null => 'Meta atingida',
                    default => 'Em arrecadação',
                },
                $sugestao->meta ?? '—',
                (int) $sugestao->apoiantes_count,
                $sugestao->created_at->format('d/m/Y'),
            ])->all(),
            'atualizado_em' => $sugestoes->max('updated_at'),
        ];
    }

    /**
     * @param  Collection<int, object>  $documentos
     * @return array<string, mixed>
     */
    private function estatisticas(string $periodo, Carbon $inicio, Carbon $fim, Collection $documentos): array
    {
        [$inicioAnterior, $fimAnterior] = $this->intervaloAnterior($periodo, $inicio);

        $vendas = (float) Compra::whereBetween('created_at', [$inicio, $fim])->sum('total');
        $vendasAnteriores = (float) Compra::whereBetween('created_at', [$inicioAnterior, $fimAnterior])->sum('total');

        $variacao = $vendasAnteriores > 0
            ? round(($vendas - $vendasAnteriores) / $vendasAnteriores * 100, 1)
            : null;

        $ultimo = $documentos->first();

        return [
            'gerados_periodo' => $documentos->filter(fn (object $documento) => $documento->salvo_em->between($inicio, $fim))->count(),
            'documentos' => $documentos->count(),
            'novos_hoje' => $documentos->filter(fn (object $documento) => $documento->salvo_em->isToday())->count(),
            'vendas' => $this->dinheiro($vendas),
            'variacao_vendas' => $variacao,
            'ultimo_documento' => $ultimo ? $this->dataAmigavel($ultimo->salvo_em) : '—',
            'ultimo_documento_nome' => $ultimo?->nome ?? 'Nenhum documento salvo',
        ];
    }

    /**
     * Lista os CSVs salvos, do mais recente para o mais antigo.
     *
     * @return Collection<int, object>
     */
    private function documentosSalvos(): Collection
    {
        $disco = Storage::disk('local');

        return collect($disco->files(self::PASTA))
            ->map(fn (string $caminho) => basename($caminho))
            ->filter(fn (string $arquivo) => $this->nomeDeArquivoValido($arquivo))
            ->map(function (string $arquivo) use ($disco) {
                [$tipo, $periodo] = explode('_', $arquivo);

                return (object) [
                    'arquivo' => $arquivo,
                    'nome' => self::TIPOS[$tipo][0].' · '.(self::PERIODOS[$periodo] ?? $periodo),
                    'tamanho' => $this->tamanhoLegivel($disco->size(self::PASTA.'/'.$arquivo)),
                    'salvo_em' => Carbon::createFromTimestamp($disco->lastModified(self::PASTA.'/'.$arquivo)),
                ];
            })
            ->sortByDesc('salvo_em')
            ->values();
    }

    /**
     * @param  array{colunas: array<int, string>, linhas: array<int, array<int, string|int>>}  $dados
     */
    private function gerarCsv(array $dados): string
    {
        $saida = fopen('php://temp', 'r+');

        // BOM para o Excel abrir os acentos corretamente
        fwrite($saida, "\xEF\xBB\xBF");
        fputcsv($saida, $dados['colunas'], ';', escape: '');

        foreach ($dados['linhas'] as $linha) {
            fputcsv($saida, $linha, ';', escape: '');
        }

        rewind($saida);
        $conteudo = stream_get_contents($saida);
        fclose($saida);

        return $conteudo;
    }

    private function periodoDaRequisicao(Request $request): string
    {
        $periodo = $request->input('periodo');

        return is_string($periodo) && isset(self::PERIODOS[$periodo]) ? $periodo : 'mes';
    }

    /**
     * @return array{0: Carbon, 1: Carbon}
     */
    private function intervalo(string $periodo): array
    {
        $agora = Carbon::now();

        return match ($periodo) {
            'hoje' => [$agora->copy()->startOfDay(), $agora->copy()->endOfDay()],
            'semana' => [$agora->copy()->startOfWeek(), $agora->copy()->endOfWeek()],
            'ano' => [$agora->copy()->startOfYear(), $agora->copy()->endOfYear()],
            default => [$agora->copy()->startOfMonth(), $agora->copy()->endOfMonth()],
        };
    }

    /**
     * Mesmo intervalo, um período antes (para calcular a variação).
     *
     * @return array{0: Carbon, 1: Carbon}
     */
    private function intervaloAnterior(string $periodo, Carbon $inicio): array
    {
        return match ($periodo) {
            'hoje' => [$inicio->copy()->subDay(), $inicio->copy()->subDay()->endOfDay()],
            'semana' => [$inicio->copy()->subWeek(), $inicio->copy()->subWeek()->endOfWeek()],
            'ano' => [$inicio->copy()->subYear(), $inicio->copy()->subYear()->endOfYear()],
            default => [$inicio->copy()->subMonthNoOverflow(), $inicio->copy()->subMonthNoOverflow()->endOfMonth()],
        };
    }

    private function nomeDoArquivo(string $tipo, string $periodo): string
    {
        return $tipo.'_'.$periodo.'_'.now()->format('Ymd_His').'.csv';
    }

    private function nomeDeArquivoValido(string $arquivo): bool
    {
        $tipos = implode('|', array_keys(self::TIPOS));
        $periodos = implode('|', array_keys(self::PERIODOS));

        return (bool) preg_match('/^('.$tipos.')_('.$periodos.')_\d{8}_\d{6}\.csv$/', $arquivo);
    }

    private function dataAmigavel(?Carbon $data): string
    {
        if ($data === null) {
            return '—';
        }

        return match (true) {
            $data->isToday() => 'Hoje, '.$data->format('H:i'),
            $data->isYesterday() => 'Ontem, '.$data->format('H:i'),
            default => $data->format('d/m/Y'),
        };
    }

    private function dinheiro(float|string|null $valor): string
    {
        return 'R$ '.number_format((float) $valor, 2, ',', '.');
    }

    private function tamanhoLegivel(int $bytes): string
    {
        if ($bytes >= 1024 * 1024) {
            return number_format($bytes / 1024 / 1024, 1, ',', '.').' MB';
        }

        return max(1, (int) round($bytes / 1024)).' KB';
    }
}
