<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tela de Pesquisa - NANABOROK</title>
    @vite('resources/css/tela_pesquisa.css')
</head>
<body>

    <!-- CABEÇALHO -->
    <header>
        <div class="topo">
            <div class="logo">
                <img src="img/logo.png" alt="Logo NANABOROK">
            </div>

            <div class="pesquisa" role="search" action="{{ route('tela.pesquisa') }}" method="GET">
                <span>🔍</span>
                <input type="text" name="pesquisa" value="{{ $termo }}" placeholder="Pesquise produtos e muito mais...">
            </div>

            <div class="acoes">
                <button type="button" aria-label="Notificações">🔔</button>
                <button type="button" aria-label="Carrinho">🛒</button>
                <button type="button" class="perfil" aria-label="Perfil">👤</button>
            </div>
        </div>

        <nav class="menu-principal">
            <a href="{{ route('vitrine') }}">Home</a>
            <a href="#">Projetos</a>
            <a href="{{ route('personalizacao') }}" class="personalizar">Personalize sua roupa</a>
            <a href="#">Sobre nós</a>
        </nav>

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

    <!-- MAIN (CONTEÚDO PRINCIPAL + FILTROS + 08 PRODUTOS + PAGINAÇÃO) -->
    <main class="container-pesquisa">
        <!-- BARRA LATERAL DE FILTROS -->
        <aside class="filtros-sidebar">
            <div class="filtros-header">
                <h3><span>⚙️</span> Filtros</h3>
                <a href="#" class="limpar-tudo">Limpar tudo</a>
            </div>

            <div class="grupo-filtro">
                <h4>Categoria</h4>
                <label class="checkbox-container">
                    <input type="checkbox" checked> Camisetas
                    <span class="quantidade">(48)</span>
                </label>
            </div>

            <div class="grupo-filtro">
                <h4>Tamanho</h4>
                <label class="checkbox-container"><input type="checkbox"> P <span class="quantidade">(12)</span></label>
                <label class="checkbox-container"><input type="checkbox"> M <span class="quantidade">(12)</span></label>
                <label class="checkbox-container"><input type="checkbox"> G <span class="quantidade">(12)</span></label>
                <label class="checkbox-container"><input type="checkbox"> GG <span class="quantidade">(12)</span></label>
            </div>

            <div class="grupo-filtro">
                <h4>Cor</h4>
                <div class="paleta-cores">
                    <span class="cor" style="background: #ffffff; border: 1px solid #ccc;"></span>
                    <span class="cor" style="background: #000000;"></span>
                    <span class="cor" style="background: #1b2a4a;"></span>
                    <span class="cor" style="background: #7d8b9b;"></span>
                    <span class="cor" style="background: #e8ded1;"></span>
                    <span class="mais-cores">+3</span>
                </div>
            </div>

            <div class="grupo-filtro">
                <h4>Faixa de preço</h4>
                <div class="slider-preco">
                    <input type="range" min="39.90" max="199.90" value="199.90">
                    <div class="valores-preco">
                        <span>R$ 39,90</span>
                        <span>R$ 199,90</span>
                    </div>
                </div>
            </div>

            <div class="grupo-filtro">
                <h4>Disponibilidade</h4>
                <label class="checkbox-container">
                    <input type="checkbox" checked> Em estoque
                    <span class="quantidade">(48)</span>
                </label>
            </div>

            <div class="grupo-filtro">
                <h4>Avaliação</h4>
                <label class="checkbox-container"><input type="checkbox"> ⭐⭐⭐⭐⭐ <span class="quantidade">(20)</span></label>
                <label class="checkbox-container"><input type="checkbox"> ⭐⭐⭐⭐☆ <span class="quantidade">(16)</span></label>
                <label class="checkbox-container"><input type="checkbox"> ⭐⭐⭐☆☆ <span class="quantidade">(8)</span></label>
                <label class="checkbox-container"><input type="checkbox"> ⭐⭐☆☆☆ <span class="quantidade">(4)</span></label>
            </div>
        </aside>

        <!-- ÁREA DE RESULTADOS DA PESQUISA -->
        <section class="conteudo-resultados">
            <!-- CABEÇALHO DA RESULTADOS -->
            <div class="header-resultados">
                <div class="titulo-busca">
                    <h2>Resultados para: <span>{{ $termo }}</span></h2>
                    <p class="contador-produtos">{{ $produtos->total() }} produto(s) encontrado(s)</p>
                </div>

                <div class="ordenacao-e-tags">
                    <div class="ordenar-por">
                        <label>Ordenar por:</label>
                        <select>
                            <option>Mais relevantes</option>
                            <option>Mais recentes</option>
                            <option>Menor preço</option>
                            <option>Maior preço</option>
                        </select>
                    </div>
                    <div class="botoes-ordenacao-rapida">
                        <button class="btn-tag active">Mais relevantes</button>
                        <button class="btn-tag">Mais recentes</button>
                        <button class="btn-tag">Menor preço</button>
                        <button class="btn-tag">Maior preço</button>
                    </div>
                </div>
            </div>

            <!-- GRID DE 08 PRODUTOS -->
            <div class="grid-produtos">
                @forelse ($produtos as $produto)
                    @php $foto = $produto->imagens->firstWhere('principal', true) ?? $produto->imagens->first();@endphp

                    <article class="card-produto">
                        <div class="imagem-container">
                            @if ($foto)
                                <a href="{{ route('produto.mostrar', $produto) }}" class="link-imagem">
                                    <img src="{{ asset('storage/'.$foto->caminho) }}" alt="{{ $produto->nome_produto }}">
                                </a>
                            @endif
                            <button class="btn-favorito" aria-label="Adicionar aos favoritos">🤍</button>
                            <button class="btn-carrinho" aria-label="Adicionar ao carrinho">🛒</button>
                        </div>
                        <div class="info-produto">
                            <h3 class="nome-produto"><a href="{{ route('produto.mostrar', $produto) }}">{{ $produto->nome_produto }}</a></h3>
                            <div class="precos">
                                <span class="preco-atual">R$ {{ number_format($produto->preco, 2, ',', '.') }}</span>
                            </div>
                            @if ($produto->estoque > 0)
                                <span class="status-estoque em-estoque">● Em estoque</span>
                            @else
                                <span class="status-estoque">● Indisponível</span>
                            @endif
                        </div>
                    </article>

                @empty
                    <p>Nenhum produto encontrado para "{{ $termo }}".</p>
                @endforelse
            </div>

            <!-- PAGINAÇÃO -->
            @if ($produtos->hasPages())
                <div class="paginacao">
                    @if ($produtos->onFirstPage())
                        <button type="button" class="btn-paginacao anterior" disabled>‹</button>
                    @else
                        <a href="{{ $produtos->previousPageUrl() }}" class="btn-paginacao anterior">‹</a>
                    @endif

                    <div class="paginas-numeros">
                        @foreach ($produtos->getUrlRange(1, $produtos->lastPage()) as $pagina => $url)
                            <a href="{{ $url }}" class="pagina-num {{ $pagina == $produtos->currentPage() ? 'active' : '' }}">{{ $pagina }}</a>
                        @endforeach
                    </div>

                    @if ($produtos->hasMorePages())
                        <a href="{{ $produtos->nextPageUrl() }}" class="btn-paginacao proximo">›</a>
                    @else
                        <button type="button" class="btn-paginacao proximo" disabled>›</button>
                    @endif
                </div>
            @endif
        </section>
    </main>

    <!-- RODAPÉ -->
    <footer>
        <!-- BENEFÍCIOS -->
        <section class="beneficios">
            <div class="beneficio">
                <div class="beneficio-icone"><span>🚚</span></div>
                <div>
                    <h3>Entrega rápida</h3>
                    <p>Seu pedido com agilidade<br>e segurança.</p>
                </div>
            </div>

            <div class="beneficio">
                <div class="beneficio-icone">
                    <img src="img/bandeira_brasil.png" alt="Brasil">
                </div>
                <div>
                    <h3>Para todo o Brasil</h3>
                    <p>Enviamos para todo o país<br>com praticidade.</p>
                </div>
            </div>

            <div class="beneficio">
                <div class="beneficio-icone"><span>🔒</span></div>
                <div>
                    <h3>Compra segura</h3>
                    <p>Seus dados protegidos<br>em todas as etapas.</p>
                </div>
            </div>
        </section>

        <hr class="divisor-footer">

        <!-- LINKS DO RODAPÉ -->
        <section class="links-footer">
            <div>
                <h3>Categorias</h3>
                <ul>
                    <li><a href="#">Camisetas <span>›</span></a></li>
                    <li><a href="#">Jalecos <span>›</span></a></li>
                    <li><a href="#">Moletons <span>›</span></a></li>
                    <li><a href="#">Calças <span>›</span></a></li>
                    <li><a href="#">Bonés <span>›</span></a></li>
                    <li><a href="#">Acessórios <span>›</span></a></li>
                    <li><a href="#">Novidades <span>›</span></a></li>
                    <li><a href="#">Promoções <span>›</span></a></li>
                </ul>
            </div>

            <div>
                <h3>Institucional</h3>
                <ul>
                    <li><a href="#">Sobre a NANABOROK <span>›</span></a></li>
                    <li><a href="#">Nossa missão <span>›</span></a></li>
                    <li><a href="#">Envie uma ideia <span>›</span></a></li>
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
                    <li><a href="#">Minha conta <span>›</span></a></li>
                    <li><a href="#">Meus pedidos <span>›</span></a></li>
                    <li><a href="#">Meus favoritos <span>›</span></a></li>
                    <li><a href="#">Meus dados <span>›</span></a></li>
                    <li><a href="#">Endereços <span>›</span></a></li>
                </ul>
            </div>
        </section>

        <!-- MARCA DO RODAPÉ -->
        <section class="marca-footer">
            <div class="logo-rodape">
                <img src="{{ asset('img/logo.png') }}" alt="Logo NANABOROK">
            </div>

            <div class="mensagem-marca">
                <h2>Vista quem você é.<br>Vista NANABOROK.</h2>
                <p>Mais que roupas, uma forma de expressão.</p>
            </div>
        </section>

        <!-- BARRA INFERIOR -->
        <section class="barra-inferior">
            <div class="seguranca-footer">
                <span class="cadeado" aria-hidden="true">🔒</span>
                <span>Loja 100% segura.</span>
            </div>

            <span class="separador-footer" aria-hidden="true">|</span>

            <p>© 2026 onvit-e. Todos os direitos reservados.</p>
        </section>
    </footer>

</body>
</html>
