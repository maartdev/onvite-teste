@extends('layouts.app')

@section('sem_categorias', true)

@section('conteudo')
    @vite('resources/css/vitrine.css')
    <section class="hero">
        <div class="hero-texto">
            <h1>Sua vitrine,<br>do seu jeito!</h1>
            <p>Encontre os produtos da NANABOROK<br>em um só lugar.</p>
            <a href="/produtos" class="btn-hero">Ver produtos</a>
        </div>
        <div class="hero-produtos">
            <img class="hp hp-camiseta" src="{{ asset('img/produtos/camiseta.png') }}" alt="Camiseta azul marinho">
            <img class="hp hp-jaleco" src="{{ asset('img/produtos/jaleco.png') }}" alt="Jaleco branco">
            <img class="hp hp-moletom" src="{{ asset('img/produtos/moletom.png') }}" alt="Moletom preto">
        </div>
    </section>

    <main class="loja">
        <div class="cupom">
            <img src="./imagens/icones/cupom.png" alt="" width="28" height="28">
            <div>
                <h3>10% OFF</h3>
                <small>na primeira compra</small>
            </div>
            <p>Use o cupom: <span>NANABOROK</span></p>
        </div>

        <section class="destaques">
            <div class="destaques-topo">
                <h2>Produtos em destaque</h2>
                <a href="/produtos">Ver todos os produtos ↗</a>
            </div>

            <div class="divProd">
                @forelse ($produtos as $produto)
                    @php $foto = $produto->imagens->firstWhere('principal', true) ?? $produto->imagens->first(); @endphp

                    <article class="produto">
                        <a href="{{ route('produto.mostrar', $produto) }}">
                            <div class="foto">
                                @if ($foto)
                                    <img src="{{ asset('storage/'.$foto->caminho) }}" alt="{{ $produto->nome_produto }}">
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
                    <img src="./imagens/icones/entrega.png" alt="">
                </div>
                <div>
                    <h3>Entrega rápida</h3>
                    <p>Seu pedido com agilidade<br>e segurança.</p>
                </div>
            </div>

            <div class="beneficio">
                <div class="beneficio-icone">
                    <img src="./imagens/icones/brasil.png" alt="">
                </div>
                <div>
                    <h3>Para todo o Brasil</h3>
                    <p>Enviamos para todo o país<br>com praticidade.</p>
                </div>
            </div>

            <div class="beneficio">
                <div class="beneficio-icone">
                    <img src="./imagens/icones/escudo.png" alt="">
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
                    <li><a href="/camisetas">Camisetas <span>›</span></a></li>
                    <li><a href="/jalecos">Jalecos <span>›</span></a></li>
                    <li><a href="/moletons">Moletons <span>›</span></a></li>
                    <li><a href="/calcas">Calças <span>›</span></a></li>
                    <li><a href="/bones">Bonés <span>›</span></a></li>
                    <li><a href="/acessorios">Acessórios <span>›</span></a></li>
                    <li><a href="/novidades">Novidades <span>›</span></a></li>
                    <li><a href="/promocoes">Promoções <span>›</span></a></li>
                </ul>
            </div>

            <div>
                <h3>Institucional</h3>
                <ul>
                    <li><a href="/sobre">Sobre a NANABOROK <span>›</span></a></li>
                    <li><a href="/missao">Nossa missão <span>›</span></a></li>
                    <li><a href="/ideias">Envie uma ideia <span>›</span></a></li>
                </ul>
            </div>

            <div>
                <h3>Atendimento</h3>
                <ul>
                    <li><a href="/ajuda">Central de ajuda <span>›</span></a></li>
                    <li><a href="/trocas">Trocas e devoluções <span>›</span></a></li>
                    <li><a href="/pagamento">Formas de pagamento <span>›</span></a></li>
                    <li><a href="/prazo-entrega">Prazo de entrega <span>›</span></a></li>
                    <li><a href="/acompanhar">Acompanhe seu pedido <span>›</span></a></li>
                    <li><a href="/pedido-confirmado">Pedido confirmado <span>›</span></a></li>
                </ul>
            </div>

            <div>
                <h3>Minha conta</h3>
                <ul>
                    <li><a href="/conta">Minha conta <span>›</span></a></li>
                    <li><a href="/pedidos">Meus pedidos <span>›</span></a></li>
                    <li><a href="/favoritos">Meus favoritos <span>›</span></a></li>
                    <li><a href="/dados">Meus dados <span>›</span></a></li>
                    <li><a href="/enderecos">Endereços <span>›</span></a></li>
                </ul>
            </div>
        </section>

        <section class="marca-footer">
            <div class="logo-rodape">
                <img src="./imagens/barra/logo.jpeg" alt="NANABOROK Clothes">
            </div>
            <div class="mensagem-marca">
                <h2>Vista quem você é.<br>Vista NANABOROK.</h2>
                <p>Mais que roupas, uma forma de expressão.</p>
            </div>
        </section>
    </footer>

@endsection
