<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $produto->nome_produto }} - NANABOROK</title>

    <!-- CSS -->
    @vite('resources/css/tela_produto.css')
</head>

<body>

    <header>

        <div class="topo">
            <div class="logo">
                <span>NANA</span>
                <span>BOROK</span>
            </div>
            <div class="pesquisa">
                <span>🔍</span>
                <input
                    type="text"
                    placeholder="Pesquise produtos e muito mais..."
                >
            </div>
            <div class="acoes">
                <button>🔔</button>
                <a href="{{ route('carrinho.index') }}" aria-label="Carrinho">🛒</a>
                <button class="perfil">👤</button>
            </div>

        </div>
        <nav class="menu">

            <a href="#">Camisetas</a>
            <a href="#">Jalecos</a>
            <a href="#">Moletons</a>
            <a href="#">Calças</a>
            <a href="#">Bonés</a>
            <a href="#">Acessórios</a>
            <a href="#">Novidades</a>
            <a href="#">Promoções</a>

        </nav>

    </header>

    <main>

            <form id="form-carrinho" action="{{ route('carrinho.adicionar') }}" method="POST" hidden>
                @csrf
                <input type="hidden" name="produto_id" value="{{ $produto->idproduto }}">
            </form>

            <div class="breadcrumb">

                <a href="{{ route('vitrine') }}">Página inicial</a>

                <span>›</span>

                <a href="#">Novidades</a>

                <span>›</span>

                <span>{{ $produto->nome_produto }}</span>

            </div>

            <section class="produto">

                @php
                    $fotos = $produto->imagens->sortBy(fn ($imagem) => $imagem->principal ? 0 : 1)->values();
                    $foto = $fotos->first();
                @endphp

                @if (session('sucesso'))
                    <div class="aviso aviso-sucesso">{{ session('sucesso') }}</div>
                @endif

                @if ($errors->any())
                    <div class="aviso aviso-erro">{{ $errors->first() }}</div>
                @endif

                    <div class="galeria">

                        <div class="imagem-principal">
                            @if ($foto)
                                <img
                                    id="foto-principal"
                                    src="{{ asset('storage/'.$foto->caminho) }}"
                                    alt="{{ $produto->nome_produto }}"
                                >
                            @endif

                            <button class="favorito">♡</button>
                        </div>

                        <div class="miniaturas">
                            @foreach ($fotos as $indice => $miniatura)
                                <img
                                    src="{{ asset('storage/'.$miniatura->caminho) }}"
                                    alt="{{ $produto->nome_produto }} - foto {{ $indice + 1 }}"
                                    onclick="document.getElementById('foto-principal').src=this.src"
                                >
                            @endforeach
                        </div>

                    </div>


                <div class="informacoes">

                    <p class="marca">
                        by <strong>NANABOROK</strong>
                    </p>

                    <div class="avaliacao">

                        <span class="estrelas">
                            ★★★
                            <span class="estrela-vazia">★★</span>
                        </span>

                        <strong>4.8</strong>

                        <a href="#">
                            (125 avaliações)
                        </a>

                    </div>

                    <h1>
                        {{ $produto->nome_produto }}
                    </h1>

                    <p class="preco">
                        R$ {{ number_format($produto->preco, 2, ',', '.') }}
                    </p>

                    <div class="estoque">

                        @if ($produto->estoque > 0)
                            <span class="check">✓</span>

                            <div>
                                <strong>Em estoque</strong>
                                <p>Pronto para envio</p>
                            </div>
                        @else
                            <span class="check indisponivel">✕</span>

                            <div>
                                <strong>Indisponível</strong>
                                <p>Sem estoque no momento</p>
                            </div>
                        @endif

                    </div>

                    @php
                        $tamanhosProduto = array_filter(explode(',', $produto->tamanho));
                        $coresProduto = array_filter(explode(',', (string) $produto->cor));
                        $paleta = config('produto.cores');
                    @endphp

                    @if (count($coresProduto))
                        <div class="opcao">
                            <strong>Cor:</strong>
                            <span id="cor-escolhida">{{ count($coresProduto) === 1 ? str_replace('-', ' ', reset($coresProduto)) : 'Escolha uma cor' }}</span>
                        </div>

                        <div class="cores">
                            @foreach ($coresProduto as $cor)
                                <label title="{{ str_replace('-', ' ', $cor) }}">
                                    <input type="radio" name="cor" value="{{ $cor }}" form="form-carrinho" required @checked(count($coresProduto) === 1)>
                                    <span class="cor" style="background: {{ $paleta[$cor] ?? '#cccccc' }}"></span>
                                </label>
                            @endforeach
                        </div>
                    @endif

                    <div class="tamanho-titulo">

                        <strong>Tamanho:</strong>

                        <a href="#">
                            ↗ Guia de tamanhos
                        </a>

                    </div>

                    <div class="tamanhos">

                        @foreach ($tamanhosProduto as $tamanho)
                            <label>
                                <input type="radio" name="tamanho" value="{{ $tamanho }}" form="form-carrinho" required @checked(count($tamanhosProduto) === 1)>
                                <span>{{ $tamanho }}</span>
                            </label>
                        @endforeach

                    </div>

                    <div class="descricao">

                        <h2>
                            Descrição
                        </h2>

                        <p>
                            {{ $produto->desc_produto ?? 'Sem descrição' }}
                        </p>

                    </div>

                </div>

                <aside class="pagamento">

                    <div class="formas-pagamento">

                        <h2>
                            Formas de Pagamento
                        </h2>

                        <p class="subtitulo">
                            Escolha qual a melhor forma de pagamento
                        </p>

                        <div class="forma">

                            <span class="icone">
                                ◆
                            </span>

                            <div>
                                <strong>Pix</strong>
                                <p>Pague à vista com o pix</p>
                            </div>

                        </div>

                        <div class="forma">

                            <span class="icone">
                                ▣
                            </span>

                            <div>
                                <strong>Cartão de crédito</strong>
                                <p>Adicione seu cartão</p>
                            </div>

                        </div>

                        <div class="forma">

                            <span class="icone">
                                ▥
                            </span>

                            <div>
                                <strong>Boleto bancário</strong>
                                <p>Pague daqui a 30 dias</p>
                            </div>

                        </div>

                        <div class="forma">

                            <span class="icone">
                                $
                            </span>

                            <div>
                                <strong>Nanacash</strong>
                                <p>Use seu saldo disponível</p>
                            </div>

                        </div>

                    </div>

                    <button type="submit" form="form-carrinho" name="acao" value="comprar" class="comprar" @disabled($produto->estoque <= 0)>
                        Comprar Agora
                    </button>

                    <button type="submit" form="form-carrinho" name="acao" value="adicionar" class="carrinho" @disabled($produto->estoque <= 0)>
                        Adicionar ao Carrinho
                    </button>

                </aside>

            </section>

        <section class="secao-avaliacoes">

                <div class="lista-avaliacoes">

                <h2>Avaliações</h2>
                <p>Veja o que estão falando a respeito do produto</p>

                <article class="avaliacao-cliente">

                    <div class="dados-cliente">
                        <span class="estrelas">★★★★★</span>
                        <strong>Amanda C.</strong>
                        <small>14/09/2026</small>
                    </div>

                    <p>
                        A estampa é simplesmente perfeita. Além do mais,
                        o tecido é de ótima qualidade e não deixa a desejar.
                    </p>

                </article>

                <article class="avaliacao-cliente">

                    <div class="dados-cliente">
                        <span class="estrelas">★★★★☆</span>
                        <strong>Leandra B.</strong>
                        <small>12/09/2026</small>
                    </div>

                    <p>
                        Muito boa, qualidade ótima e vestiu bem.
                    </p>

                </article>

                <button class="ver-mais">
                    Ver mais⌄
                </button>

            </div>

            <div class="resumo-avaliacoes">

                <div class="nota-geral">
                    <strong>4,8</strong>
                    <span>(125 avaliações)</span>
                </div>

                <div class="nota-linha">
                    <div class="barra">
                        <div style="width: 86%"></div>
                    </div>
                    <span>5 ★</span>
                </div>

                <div class="nota-linha">
                    <div class="barra">
                        <div style="width: 92%"></div>
                    </div>
                    <span>4 ★</span>
                </div>

                <div class="nota-linha">
                    <div class="barra">
                        <div style="width: 52%"></div>
                    </div>
                    <span>3 ★</span>
                </div>

                <div class="nota-linha">
                    <div class="barra">
                        <div style="width: 19%"></div>
                    </div>
                    <span>2 ★</span>
                </div>

                <div class="nota-linha">
                    <div class="barra">
                        <div style="width: 7%"></div>
                    </div>
                    <span>1 ★</span>
                </div>

            </div>

        </section>

        <section class="recomendacoes">

            <h2>Você também pode gostar</h2>
            <p>Produtos parecidos com este</p>

            <div class="lista-produtos">

                @forelse ($recomendados as $item)
                    @php $fotoItem = $item->imagens->firstwhere('principal', true) ?? $item->imagens->first(); @endphp

                    <a href="{{ route('produto.mostrar', $item) }}" class="card-produto">
                        @if ($fotoItem)
                            <img src="{{ asset('storage/'.$fotoItem->caminho) }}" alt="{{ $item->nome_produto }}">
                        @endif

                        <h3>{{ $item->nome_produto }}</h3>
                        <p class="preco-card">R$ {{ number_format($item->preco, 2, ',', '.') }}</p>
                    </a>
                @empty
                    <p>Nenhum outro produto por enquanto</p>
                @endforelse

            </div>

        </section>

        <section class="informacoes-confianca">

            <div class="beneficio">
                <span class="icone-beneficio">🚚</span>

                <div>
                    <h3>Entrega rápida</h3>
                    <p>Para todo o Brasil</p>
                </div>
            </div>

            <div class="beneficio">
                <span class="icone-beneficio">🛡️</span>

                <div>
                    <h3>Compra segura</h3>
                    <p>Seus dados protegidos</p>
                </div>
            </div>

            <div class="beneficio">
                <span class="icone-beneficio">💡</span>

                <div>
                    <h3>Dê uma ideia</h3>
                    <p>
                        Ao comprar, participe da comunidade
                        de sugestões
                    </p>
                </div>
            </div>

        </section>

        <div class="compartilhar-produto">

            <span>🔗</span>

            <div>
                <h3>Compartilhe esse produto</h3>
                <p>Envie para um amigo</p>
            </div>

            <button type="button"
                    onclick="navigator.clipboard.writeText(window.location.href)">
                Compartilhar
            </button>

        </div>

    </main>

    <footer class="rodape">

        <div class="conteudo-rodape">

            <!-- Marca -->

            <div class="rodape-marca">

                <div class="logo">
                    <span>NANA</span>
                    <span>BOROK</span>
                </div>

                <p>
                    Seu estilo, suas ideias e sua identidade.
                    Descubra produtos e ajude a criar novidades
                    com a NANABOROK.
                </p>

            </div>

            <div class="coluna-rodape">

                <h3>Institucional</h3>

                <a href="#">Sobre nós</a>
                <a href="#">Como funciona</a>
                <a href="#">Nossas novidades</a>
                <a href="#">Fale conosco</a>

            </div>

            <div class="coluna-rodape">

                <h3>Ajuda e suporte</h3>

                <a href="#">Central de ajuda</a>
                <a href="#">Entrega e frete</a>
                <a href="#">Trocas e devoluções</a>
                <a href="#">Perguntas frequentes</a>

            </div>

            <div class="coluna-rodape">

                <h3>Informações legais</h3>

                <a href="#">Política de privacidade</a>
                <a href="#">Termos de uso</a>
                <a href="#">Política de cookies</a>

            </div>

        </div>

        <div class="rodape-inferior">

            <p>
                © 2026 NANABOROK. Todos os direitos reservados.
            </p>

            <p>
                Feito para quem gosta de criar e compartilhar.
            </p>

        </div>

    </footer>

    <script>
        document.querySelectorAll('input[name="cor"]').forEach(function (input){
            input.addEventListener('change', function(){
                document.getElementById('cor-escolhida').textcontent = input.closest('label').title;
            });
        });
    </script>

</body>

</html>
