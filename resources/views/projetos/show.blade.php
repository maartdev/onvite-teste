@extends('layouts.app')

@section('conteudo')
    @php
        $pedido = $sugestao->pedido;
        $titulo = $pedido?->titulo_ideia ?? 'Projeto #' . $sugestao->id;
        $autor = $pedido?->cliente?->nome ?? 'Autor não informado';
        $imagem = $pedido?->estampa_img
            ? asset('storage/' . $pedido->estampa_img)
            : asset('img/produtos/camiseta.png');

        $percentual = (float) $sugestao->percentualMeta();
        $larguraBarra = min(max($percentual, 0), 100);
        $apoiantesQtd = $sugestao->apoiantes();
        $metaQtd = (int) ($sugestao->meta ?? 0);
        $dias = $sugestao->diasRestantes();
        $statusRotulo = $sugestao->liberada_em ? 'Aprovada' : 'Em andamento';

        $detalhesMontados = collect([
            $pedido?->gola ? 'Gola ' . $pedido->gola : null,
            $pedido?->manga ? 'Manga ' . $pedido->manga : null,
            $pedido?->qntd ? $pedido->qntd . ' un. no pedido base' : null,
            $pedido?->texto ? 'Texto: "' . $pedido->texto . '"' : null,
        ])->filter()->implode(' • ');
    @endphp

    {{-- BREADCRUMB --}}
    <nav class='flex items-center gap-2 px-6 py-2 text-xs text-gray-600'>
        <a href="{{ route('projetos') }}" class='hover:underline'>Projetos</a>
        <x-heroicon-o-chevron-right class='size-3'/>
        <a href="{{ route('projetos', ['status' => [$sugestao->liberada_em ? 'aprovada' : 'andamento']]) }}" class='hover:underline'>
            {{ $statusRotulo }}
        </a>
        <x-heroicon-o-chevron-right class='size-3'/>
        <span class='font-semibold text-blue-950'>{{ $titulo }}</span>
    </nav>

    {{-- FEEDBACK DE SESSÃO / VALIDAÇÃO --}}
    @if (session('sucesso'))
        <div class='mx-auto mt-3 max-w-5xl rounded-xl border border-emerald-300 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-900'>
            {{ session('sucesso') }}
        </div>
    @endif

    @if ($errors->any())
        <div class='mx-auto mt-3 max-w-5xl rounded-xl border border-rose-300 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-900'>
            {{ $errors->first() }}
        </div>
    @endif

    {{-- BANNER: barra de progresso + título + imagem + card de apoio --}}
    <section class='bg-[radial-gradient(ellipse_at_center,#4a6fd8_0%,#ffffff_100%)] px-6 py-6'>

        {{-- Barra de progresso dinâmica --}}
        <div class='mx-auto max-w-3xl'>
            <div class='relative h-2 rounded-full bg-white'>
                <div class='h-2 rounded-full bg-blue-700 transition-all duration-300' style="width: {{ $larguraBarra }}%"></div>
                <div class='absolute top-1/2 size-4 -translate-x-1/2 -translate-y-1/2 rounded-full bg-blue-700 transition-all duration-300' style="left: {{ $larguraBarra }}%"></div>
            </div>
        </div>

        <h1 class='mt-3 text-center text-3xl font-bold text-white drop-shadow-sm'>{{ $titulo }}</h1>

        <div class='mx-auto mt-6 flex max-w-5xl flex-col items-center justify-center gap-8 md:flex-row md:items-start md:gap-12'>

            {{-- Esquerda: imagem + autor --}}
            <div>
                <img src="{{ $imagem }}" alt="{{ $titulo }}" class='size-72 rounded-2xl bg-gray-300 object-cover'>
                <div class='mt-2 flex items-center gap-2 text-sm text-blue-950'>
                    <img src="{{ asset('img/barra/avatar.png') }}" alt="{{ $autor }}" class='size-6 rounded-full object-cover'>
                    <span>Por <span class='font-bold'>{{ $autor }}</span></span>
                </div>
            </div>

            {{-- Direita: card branco --}}
            <div class='w-full max-w-[28rem] rounded-3xl bg-white p-6 text-center shadow-lg'>
                @if ($sugestao->prazo)
                    <p class='text-sm text-gray-500'>
                        Apoie até {{ $sugestao->prazo->format('d/m/Y') }} às {{ $sugestao->prazo->format('H:i') }}.
                    </p>
                @else
                    <p class='text-sm text-gray-500'>Prazo em definição.</p>
                @endif

                <p class='mt-4 text-4xl font-bold text-blue-950'>
                    {{ $dias == 1 ? '1 dia' : $dias . ' dias' }}
                </p>
                <p class='text-sm text-gray-500'>
                    {{ $dias == 1 ? 'Restante para apoiar' : 'Restantes para apoiar' }}
                </p>

                <p class='mt-4 text-sm italic font-semibold text-blue-950'>
                    {{ $apoiantesQtd }} de {{ $metaQtd }} {{ $metaQtd == 1 ? 'pessoa apoiou' : 'pessoas apoiaram' }} esse projeto ({{ number_format($percentual, 2, ',', '.') }}%)
                </p>
                <x-heroicon-s-user-plus class='mx-auto mt-1 size-5 text-blue-700'/>

                {{-- Botão principal de apoio --}}
                @auth
                    <button
                        type='button'
                        onclick="abrirModalApoio()"
                        class='mt-4 block w-full cursor-pointer rounded-lg bg-blue-700 py-3 font-semibold text-white hover:bg-blue-800'
                    >
                        Apoiar projeto (mínimo R$ {{ number_format($valorMinimoApoio, 2, ',', '.') }})
                    </button>
                @else
                    <a
                        href="{{ route('login') }}"
                        class='mt-4 block w-full rounded-lg bg-blue-700 py-3 font-semibold text-white hover:bg-blue-800'
                    >
                        Entre para apoiar (mínimo R$ {{ number_format($valorMinimoApoio, 2, ',', '.') }})
                    </a>
                @endauth

                {{-- Botões secundários --}}
                <div class='mt-3 grid grid-cols-2 gap-3'>
                    <form method="POST" action="{{ route('sugestoes.curtir', $sugestao->id) }}" class='w-full'>
                        @csrf
                        <button type='submit' class='flex w-full cursor-pointer items-center justify-center gap-2 rounded-lg bg-gray-200 py-3 text-sm hover:bg-gray-300'>
                            @if ($curtido)
                                <x-heroicon-s-heart class='size-5 text-rose-600'/>
                                <span class='font-semibold text-rose-600'>Curtido ({{ $sugestao->curtidas_count }})</span>
                            @else
                                <x-heroicon-o-heart class='size-5'/>
                                <span>Curtir ({{ $sugestao->curtidas_count }})</span>
                            @endif
                        </button>
                    </form>

                    <button
                        type='button'
                        onclick="copiarLinkProjeto(this)"
                        class='flex cursor-pointer items-center justify-center gap-2 rounded-lg bg-gray-200 py-3 text-sm hover:bg-gray-300'
                    >
                        <x-heroicon-o-paper-airplane class='size-5'/>
                        <span>Compartilhar</span>
                    </button>
                </div>
            </div>
        </div>
    </section>

    {{-- ESPECIFICAÇÕES DO PRODUTO --}}
    <section class='py-8'>
        <h2 class='border-b border-gray-300 pb-6 text-center text-3xl font-bold text-blue-700'>
            Especificações do produto
        </h2>

        <div class='mx-auto mt-10 grid max-w-6xl grid-cols-1 gap-6 rounded-3xl bg-gradient-to-r from-indigo-200 to-white p-8 text-center md:grid-cols-[2fr_2fr_1fr_1fr_1fr]'>

            <div>
                <h3 class='font-bold text-blue-950'>Observações</h3>
                <p class='mt-2 text-sm text-gray-700'>
                    {{ $pedido?->observacao ?: 'Sem observações adicionais.' }}
                </p>
            </div>

            <div>
                <h3 class='font-bold text-blue-950'>Detalhes</h3>
                <p class='mt-2 text-sm text-gray-700'>
                    {{ $detalhesMontados ?: 'Peça personalizada sob demanda.' }}
                </p>
            </div>

            <div>
                <h3 class='font-bold text-blue-950'>Estampa</h3>
                <p class='mt-2 text-sm text-gray-700'>
                    {{ $pedido?->estampa_pos ?: ($pedido?->estampa_img ? 'Personalizada' : 'Sem estampa') }}
                </p>
            </div>

            <div>
                <h3 class='font-bold text-blue-950'>Estilo</h3>
                <p class='mt-2 text-sm text-gray-700'>
                    {{ $pedido?->estilo ?: '—' }}
                </p>
            </div>

            <div>
                <h3 class='font-bold text-blue-950'>Cor</h3>
                <p class='mt-2 text-sm text-gray-700'>
                    {{ $pedido?->cor ?: '—' }}
                </p>
            </div>
        </div>
    </section>

    {{-- MODAL DE APOIO --}}
    @php
        $faltam = max($metaQtd - $apoiantesQtd, 0);

        $valoresRapidos = collect([$valorMinimoApoio, 50, 100])
            ->filter(fn ($v) => $v >= $valorMinimoApoio)
            ->unique()
            ->values();
    @endphp

    {{-- O clique no fundo escuro fecha o modal (só se o clique for no fundo, não no conteúdo) --}}
    <div
        id='modal-apoio'
        role='dialog'
        aria-modal='true'
        aria-labelledby='modal-apoio-titulo'
        onclick="if (event.target === this) fecharModalApoio()"
        class="{{ $errors->has('valor') ? '' : 'hidden' }} fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
    >
        <div class='max-h-[90vh] w-full max-w-lg overflow-y-auto rounded-2xl bg-white p-6 shadow-xl'>

            {{-- Cabeçalho --}}
            <div class='flex items-start justify-between gap-4 border-b border-gray-200 pb-3'>
                <div>
                    <h3 id='modal-apoio-titulo' class='text-lg font-bold text-blue-950'>Apoiar: {{ $titulo }}</h3>
                    {{-- Situação da meta: ajuda a pessoa a decidir --}}
                    <p class='mt-1 text-sm text-gray-600'>
                        @if ($faltam > 0)
                            Faltam <strong class='text-blue-950'>{{ $faltam }}</strong> {{ $faltam == 1 ? 'pessoa' : 'pessoas' }} para bater a meta
                        @else
                            Meta batida! Seu apoio ainda vale desconto.
                        @endif
                        · <strong class='text-blue-950'>{{ $dias == 1 ? '1 dia' : $dias . ' dias' }}</strong> restantes
                    </p>
                    {{-- Benefício do apoio, à esquerda, antes de a pessoa escolher o valor --}}
                    <p class='mt-1 text-sm text-gray-600'>
                        Se a meta for batida, o produto entra na loja e você ganha <strong class='text-blue-950'>desconto</strong> na compra.
                    </p>
                </div>
                <button
                    type='button'
                    onclick='fecharModalApoio()'
                    aria-label='Fechar'
                    class='cursor-pointer text-gray-500 hover:text-gray-800'
                >✕</button>
            </div>

            <form id='form-apoio' method="POST" action="{{ route('sugestoes.apoiar', $sugestao->id) }}" class='mt-4 space-y-4' novalidate>
                @csrf

                <div>
                    <label for="valor_apoio" class='block text-sm font-semibold text-blue-950'>
                        Valor do apoio
                    </label>
                    <p class='text-xs text-gray-600'>
                        Mínimo de <strong class='text-blue-700'>R$ {{ number_format($valorMinimoApoio, 2, ',', '.') }}</strong>
                        (20% do valor do produto). Sem valor máximo.
                    </p>

                    {{-- Botões de valor rápido --}}
                    {{-- aria-pressed marca o botão selecionado (o JS atualiza); o Tailwind pinta de azul --}}
                    <div class='mt-3 grid grid-cols-3 gap-3'>
                        @foreach ($valoresRapidos as $v)
                            <button
                                type='button'
                                data-valor="{{ number_format($v, 2, '.', '') }}"
                                aria-pressed='false'
                                onclick='definirValorApoio(this.dataset.valor)'
                                class='btn-valor-rapido cursor-pointer rounded-xl border-2 border-blue-700 bg-white py-3 text-lg font-bold text-blue-700 transition hover:bg-blue-50 aria-pressed:bg-blue-700 aria-pressed:text-white aria-pressed:shadow-md'
                            >
                                R$ {{ number_format($v, 0, ',', '.') }}
                            </button>
                        @endforeach
                    </div>

                    {{-- Campo com prefixo "R$" dentro --}}
                    <div class='relative mt-2'>
                        <span class='pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-sm font-semibold text-gray-500'>R$</span>
                        <input
                            type="number"
                            inputmode="decimal"
                            step="0.01"
                            min="{{ number_format($valorMinimoApoio, 2, '.', '') }}"
                            name="valor"
                            id="valor_apoio"
                            value="{{ old('valor', number_format($valorMinimoApoio, 2, '.', '')) }}"
                            data-minimo="{{ number_format($valorMinimoApoio, 2, '.', '') }}"
                            required
                            aria-describedby='erro-valor'
                            class='w-full rounded-lg border border-gray-300 py-2 pl-10 pr-3 text-sm focus:border-blue-700 focus:outline-none'
                        >
                    </div>

                    {{-- Erro: o do servidor (Laravel) ou o do JavaScript --}}
                    <p id='erro-valor' role='alert' class='{{ $errors->has("valor") ? "" : "hidden" }} mt-1 text-sm font-medium text-rose-600'>{{ $errors->first('valor') }}</p>
                </div>

                {{-- Confirmação consciente da regra do reembolso --}}
                <label class='flex cursor-pointer items-start gap-2 text-sm text-gray-800'>
                    <input type='checkbox' id='aceite-nanacash' class='mt-1 size-4 cursor-pointer accent-blue-700'>
                    <span>Entendi que, se a meta não for batida, o reembolso será em <strong>NanaCash</strong> (não em Pix nem cartão).</span>
                </label>
                <p id='erro-aceite' role='alert' class='hidden text-sm font-medium text-rose-600'>Marque a caixa para confirmar que entendeu a regra do reembolso.</p>

                <div class='flex items-center justify-end gap-3 pt-2'>
                    <button
                        type='button'
                        onclick='fecharModalApoio()'
                        class='cursor-pointer rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100'
                    >
                        Cancelar
                    </button>
                    <button
                        type='submit'
                        id='btn-confirmar-apoio'
                        class='cursor-pointer rounded-lg bg-blue-700 px-5 py-2 text-sm font-semibold text-white hover:bg-blue-800 disabled:cursor-not-allowed disabled:opacity-60'
                    >
                        Confirmar apoio
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function copiarLinkProjeto(botao) {
            navigator.clipboard.writeText(window.location.href).then(() => {
                const span = botao.querySelector('span');
                const textoOriginal = span.textContent;
                span.textContent = 'Link copiado!';
                setTimeout(() => {
                    span.textContent = textoOriginal;
                }, 2000);
            });
        }

        const modalApoio = document.getElementById('modal-apoio');
        const campoValor = document.getElementById('valor_apoio');
        const erroValor = document.getElementById('erro-valor');
        const aceite = document.getElementById('aceite-nanacash');
        const erroAceite = document.getElementById('erro-aceite');
        const formApoio = document.getElementById('form-apoio');

        function abrirModalApoio() {
            modalApoio.classList.remove('hidden');
            campoValor.focus();
            campoValor.select();
        }

        function fecharModalApoio() {
            modalApoio.classList.add('hidden');
        }

        function definirValorApoio(valor) {
            campoValor.value = valor;
            erroValor.classList.add('hidden');
            marcarBotaoSelecionado();
            campoValor.focus();
        }

        function marcarBotaoSelecionado() {
            const atual = parseFloat(campoValor.value);
            document.querySelectorAll('.btn-valor-rapido').forEach((btn) => {
                btn.setAttribute('aria-pressed', parseFloat(btn.dataset.valor) === atual ? 'true' : 'false');
            });
        }

        campoValor.addEventListener('input', () => {
            marcarBotaoSelecionado();
            erroValor.classList.add('hidden');
        });

        aceite.addEventListener('change', () => {
            if (aceite.checked) {
                erroAceite.classList.add('hidden');
            }
        });

        marcarBotaoSelecionado();

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !modalApoio.classList.contains('hidden')) {
                fecharModalApoio();
            }
        });

        formApoio.addEventListener('submit', (e) => {
            const minimo = parseFloat(campoValor.dataset.minimo);
            const valor = parseFloat(campoValor.value);
            let invalido = false;

            if (isNaN(valor) || valor < minimo) {
                erroValor.textContent = 'O valor mínimo do apoio é R$ ' + minimo.toFixed(2).replace('.', ',') + '.';
                erroValor.classList.remove('hidden');
                invalido = true;
            } else {
                erroValor.classList.add('hidden');
            }

            if (!aceite.checked) {
                erroAceite.classList.remove('hidden');
                invalido = true;
            } else {
                erroAceite.classList.add('hidden');
            }

            if (invalido) {
                e.preventDefault();
                return;
            }

            document.getElementById('btn-confirmar-apoio').disabled = true;
        });

        @if ($errors->has('valor'))
            abrirModalApoio();
        @endif
    </script>
@endsection