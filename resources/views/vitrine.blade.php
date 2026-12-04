@extends('layouts.app')

@section('titulo', 'Vitrine - NANABOROK')

@section('pagina_css')
    @vite('resources/css/vitrine.css')
@endsection

@section('conteudo')
    <section class="hero">
        <div class="hero-texto">
            <h1>Sua vitrine,<br>do seu jeito!</h1>
            <p>Encontre os produtos da NANABOROK<br>em um só lugar.</p>
            <a href="{{ route('tela.pesquisa') }}" class="btn-hero">Ver produtos</a>
        </div>
        <div class="hero-produtos">
            <img class="hp hp-camiseta" src="{{ asset('img/produtos/camiseta.png') }}" alt="Camiseta azul marinho">
            <img class="hp hp-jaleco" src="{{ asset('img/produtos/jaleco.png') }}" alt="Jaleco branco">
            <img class="hp hp-moletom" src="{{ asset('img/produtos/moletom.png') }}" alt="Moletom preto">
        </div>
    </section>

    <main class="loja">
        <div class="cupom">
            <x-heroicon-s-ticket class="cupom-icone" aria-hidden="true" />
            <div>
                <h3>10% OFF</h3>
                <small>na primeira compra</small>
            </div>
            <p>Use o cupom: <span>NANABOROK</span></p>
        </div>

        <section class="destaques">
            <div class="destaques-topo">
                <h2>Produtos em destaque</h2>
                <a href="{{ route('tela.pesquisa') }}">Ver todos os produtos ↗</a>
            </div>

            <div class="divProd">
                @forelse ($produtos as $produto)
                    @php $foto = $produto->imagens->firstWhere('principal', true) ?? $produto->imagens->first(); @endphp

                    <article class="produto">
                        <a href="{{ route('produto.mostrar', $produto) }}">
                            <div class="foto">
                                @if ($foto)
                                    <img src="{{ asset('storage/'.$foto->caminho) }}" alt="{{ $produto->nome_produto }}">
                                @else
                                    <img src="{{ asset('img/produtos/camiseta.png') }}" alt="{{ $produto->nome_produto }}">
                                @endif
                            </div>

                            <h3>{{ $produto->nome_produto }}</h3>

                            <p class="preco">R$ {{ number_format($produto->preco, 2, ',', '.') }}</p>
                        </a>
                    </article>
                @empty
                    <p>Nenhum produto em destaque no momento.</p>
                @endforelse
            </div>
        </section>
    </main>

    <footer>
        <section class="beneficios">
            <div class="beneficio">
                <div class="beneficio-icone">
                    <x-heroicon-s-truck aria-hidden="true" />
                </div>
                <div>
                    <h3>Entrega rápida</h3>
                    <p>Seu pedido com agilidade<br>e segurança.</p>
                </div>
            </div>

            <div class="beneficio">
                <div class="beneficio-icone">
                    <img src="{{ asset('img/bandeira_brasil.png') }}" alt="">
                </div>
                <div>
                    <h3>Para todo o Brasil</h3>
                    <p>Enviamos para todo o país<br>com praticidade.</p>
                </div>
            </div>

            <div class="beneficio">
                <div class="beneficio-icone">
                    <x-heroicon-s-shield-check aria-hidden="true" />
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
                <img src="{{ asset('img/barra/logo.jpeg') }}" alt="NANABOROK Clothes">
            </div>
            <div class="mensagem-marca">
                <h2>Vista quem você é.<br>Vista NANABOROK.</h2>
                <p>Mais que roupas, uma forma de expressão.</p>
            </div>
        </section>
    </footer>

@endsection
