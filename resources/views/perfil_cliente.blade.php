@extends('layouts.app')

@section('titulo', 'Meu Perfil - NANABOROK')

@section('pagina_css')
    @vite('resources/css/perfil_cliente.css')
@endsection

@section('conteudo')

    <!-- CONTEÚDO PRINCIPAL -->
    <main class="perfil-cliente">

        <!-- RESUMO DO PERFIL -->
        <section class="resumo-perfil">

            <div class="dados-usuario">
                <div class="foto-usuario">👤</div>

                <div class="informacoes-usuario">
                    <h1>{{ $cliente->nome }} <span>✏️</span></h1>
                    <p>{{ $cliente->email }}</p>
                    @if ($membroDesde)
                        <p>Membro desde {{ $membroDesde }}</p>
                    @endif
                </div>
            </div>

            <div class="saldo-resumo">
                <div class="informacoes-saldo">
                    <p class="titulo-saldo">Saldo atual</p>
                    <p class="valor-saldo">
                        R${{ number_format($saldoNanacash, 2, ',', '.') }} <span>NanaCash</span>
                    </p>
                </div>

                <div class="icone-moedas">🪙</div>
            </div>

        </section>

        <!-- PAINÉIS DO PERFIL -->
        <section class="painel-perfil">

            <!-- HISTÓRICO DE COMPRAS -->
            <article class="card-perfil historico">

                <div class="cabecalho-card">
                    <div class="titulo-card">
                        <span class="icone-card">📦</span>
                        <h2>Histórico de compras</h2>
                    </div>

                    <a href="#">Ver todos</a>
                </div>

                <div class="lista-compras">

                    @forelse ($compras as $item)
                        <a href="{{ route('compra.mostrar', $item->compra) }}" class="item-compra">
                            <div class="imagem-produto">
                                @if ($item->imagem)
                                    <img src="{{ asset('storage/'.$item->imagem) }}"
                                         alt="{{ $item->titulo }}">
                                @endif
                            </div>

                            <div class="detalhes-compra">
                                <h3>{{ $item->titulo }}</h3>
                                <p>Pedido #{{ $item->compra->id }}</p>
                                <p>{{ $item->compra->created_at->format('d/m/Y') }}</p>
                            </div>

                            <span @class(['status', 'entregue' => $item->entregue, 'transito' => ! $item->entregue])>{{ $item->status }}</span>
                        </a>
                    @empty
                        <p class="vazio-perfil">Você ainda não fez nenhuma compra.</p>
                    @endforelse

                </div>

                <a href="{{ $compras->isEmpty() ? route('vitrine') : '#' }}" class="botao-card">
                    {{ $compras->isEmpty() ? 'Ir para a loja' : 'Ver histórico completo' }}
                </a>

            </article>

            <!-- FAVORITOS -->
            <article class="card-perfil favoritos">

                <div class="cabecalho-card">
                    <div class="titulo-card">
                        <span class="icone-coracao">❤️</span>
                        <h2>Favoritos</h2>
                    </div>

                    <a href="#">Ver todos</a>
                </div>

                <div class="grade-favoritos">

                    <p class="vazio-perfil">Você ainda não tem produtos favoritos.</p>

                </div>

                <a href="#" class="botao-card">
                    Ver todos os favoritos
                </a>

            </article>

            <!-- MEUS PROJETOS -->
            <article class="card-perfil projetos">

                <div class="cabecalho-card">
                    <div class="titulo-card">
                        <span class="icone-card">💡</span>
                        <h2>Meus projetos</h2>
                    </div>

                    <a href="{{ route('projetos') }}">Ver todos</a>
                </div>

                <p class="descricao-projetos">
                    Projetos da comunidade que você apoiou.
                </p>

                <div class="lista-projetos">

                    @forelse ($projetosApoiados as $projeto)
                        @php
                            $percentual = $projeto->meta ? (int) round($projeto->apoiantes_count / $projeto->meta * 100) : 0;
                        @endphp

                        <a href="{{ route('projetos') }}" class="item-projeto">
                            <div class="imagem-projeto">
                                <img src="{{ $projeto->pedido?->estampa_img ? asset('storage/'.$projeto->pedido->estampa_img) : asset('img/produtos/camiseta.png') }}"
                                     alt="Projeto {{ $projeto->pedido?->titulo_ideia }}">
                            </div>

                            <div class="dados-projeto">
                                <h3>{{ $projeto->pedido?->titulo_ideia ?? 'Projeto' }}</h3>
                                <p>{{ $projeto->pedido?->cliente?->nome }}</p>

                                <div class="barra-progresso">
                                    <span style="width: {{ min($percentual, 100) }}%;"></span>
                                </div>

                                <p class="porcentagem">{{ $percentual }}% da meta</p>
                            </div>

                            <span class="seta-projeto">›</span>
                        </a>
                    @empty
                        <p class="vazio-perfil">Você ainda não apoiou nenhum projeto.</p>
                    @endforelse

                </div>

                <a href="{{ route('projetos') }}" class="botao-card">
                    Ver todos os projetos
                </a>

            </article>

            <!-- NANACASH -->
            <article class="card-perfil nanacash">

                <div class="cabecalho-card">
                    <div class="titulo-card">
                        <span class="icone-card">🪙</span>
                        <h2>NANACASH</h2>
                    </div>
                </div>

                <div class="conteudo-nanacash">

                    <p class="titulo-saldo">Saldo atual</p>

                    <p class="valor-saldo">
                        R${{ number_format($saldoNanacash, 2, ',', '.') }} <span>NanaCash</span>
                    </p>

                    <div class="aviso-nanacash">
                        <span>💡</span>

                        <p>
                            Disponível para obter desconto
                            em suas próximas compras.
                        </p>
                    </div>

                    <a href="#" class="link-extrato">
                        Ver extrato de transações
                    </a>

                </div>

            </article>

        </section>

    </main>

    <!-- RODAPÉ -->
    <footer>

        <section class="beneficios">

            <div class="beneficio">
                <div class="beneficio-icone">
                    <span>🚚</span>
                </div>

                <div>
                    <h3>Entrega rápida</h3>
                    <p>Seu pedido com agilidade<br>e segurança.</p>
                </div>
            </div>

            <div class="beneficio">
                <div class="beneficio-icone">
                    <img src="{{ asset('img/bandeira_brasil.png') }}" alt="Brasil">
                </div>

                <div>
                    <h3>Para todo o Brasil</h3>
                    <p>Enviamos para todo o país<br>com praticidade.</p>
                </div>
            </div>

            <div class="beneficio">
                <div class="beneficio-icone">
                    <span>🔒</span>
                </div>

                <div>
                    <h3>Compra segura</h3>
                    <p>Seus dados protegidos<br>em todas as etapas.</p>
                </div>
            </div>

        </section>

        <hr class="divisor-footer">

        <section class="links-footer">

            <div>
                <h3>Categorias</h3>
                <ul>
                    @foreach (config('produto.categorias') as $valor => $nome)
                        <li><a href="{{ route('tela.pesquisa', ['categoria' => [$valor]]) }}">{{ $nome }} <span>›</span></a></li>
                    @endforeach
                    <li><a href="{{ route('tela.pesquisa', ['ordenar' => 'recentes']) }}">Novidades <span>›</span></a></li>
                    <li><a href="#">Promoções <span>›</span></a></li>
                </ul>
            </div>

            <div>
                <h3>Institucional</h3>
                <ul>
                    <li><a href="{{ route('sobrenos') }}">Sobre a NANABOROK <span>›</span></a></li>
                    <li><a href="{{ route('sobrenos') }}">Nossa missão <span>›</span></a></li>
                    <li><a href="{{ route('personalizacao') }}">Envie uma ideia <span>›</span></a></li>
                </ul>
            </div>

            <div>
                <h3>Atendimento</h3>
                <ul>
                    <li><a href="#">Central de ajuda <span>›</span></a></li>
                    <li><a href="#">Trocas e devoluções <span>›</span></a></li>
                    <li><a href="#">Formas de pagamento <span>›</span></a></li>
                    <li><a href="#">Prazo de entrega <span>›</span></a></li>
                    <li><a href="#">Acompanhe seu pedido <span>›</span></a></li>
                    <li><a href="#">Pedido confirmado <span>›</span></a></li>
                </ul>
            </div>

            <div>
                <h3>Minha conta</h3>
                <ul>
                    <li><a href="{{ route('perfil') }}">Minha conta <span>›</span></a></li>
                    <li><a href="{{ route('perfil') }}">Meus pedidos <span>›</span></a></li>
                    <li><a href="{{ route('perfil') }}">Meus favoritos <span>›</span></a></li>
                    <li><a href="{{ route('perfil') }}">Meus dados <span>›</span></a></li>
                    <li><a href="{{ route('perfil') }}">Endereços <span>›</span></a></li>
                </ul>
            </div>

        </section>

        <section class="marca-footer">

            <div class="logo-rodape">
                <img src="{{ asset('img/logo.png') }}" alt="Logo NANABOROK">
            </div>

            <div class="mensagem-marca">
                <h2>Vista quem você é.<br>Vista NANABOROK.</h2>
                <p>Mais que roupas, uma forma de expressão.</p>
            </div>

        </section>

        <section class="barra-inferior">

            <div class="seguranca-footer">
                <span class="cadeado" aria-hidden="true">🔒</span>
                <span>Loja 100% segura.</span>
            </div>

            <span class="separador-footer" aria-hidden="true">|</span>

            <p>© 2026 onvit-e. Todos os direitos reservados.</p>

        </section>

    </footer>

@endsection
