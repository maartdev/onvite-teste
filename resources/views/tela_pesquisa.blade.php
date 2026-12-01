@extends('layouts.app')

@section('sem_categorias', true)


@section('conteudo')

    @vite('resources/css/tela_pesquisa.css')

    <main class="container-pesquisa">
        <form class="form-pesquisa" method="GET" action="{{ route('tela.pesquisa') }}">
            <input type="hidden" name="pesquisa" value="{{ $termo }}">

            <!-- BARRA LATERAL DE FILTROS -->
            <aside class="filtros-sidebar">
                <div class="filtros-header">
                    <h3><span>⚙️</span> Filtros</h3>
                    <a href="{{ route('tela.pesquisa', ['pesquisa' => $termo]) }}" class="limpar-tudo">Limpar tudo</a>
                </div>

                <div class="grupo-filtro">
                    <h4>Categoria</h4>
                    <label class="checkbox-container">
                        <input
                            type="checkbox"
                            name="categoria[]"
                            value="camisetas"
                            {{ in_array('camisetas', request('categoria', [])) ? 'checked' : '' }}
                            > Camisetas
                    </label>

                    <label class="checkbox-container">
                        <input
                            type="checkbox"
                            name="categoria[]"
                            value="jalecos"
                            {{ in_array('jalecos', request('categoria', [])) ? 'checked' : '' }}
                            > Jalecos
                    </label>

                    <label class="checkbox-container">
                        <input
                            type="checkbox"
                            name="categoria[]"
                            value="moletons"
                            {{ in_array('moletons', request('categoria', [])) ? 'checked' : '' }}
                            > Moletons
                    </label>

                    <label class="checkbox-container">
                        <input
                            type="checkbox"
                            name="categoria[]"
                            value="calcas"
                            {{ in_array('calcas', request('categoria', [])) ? 'checked' : '' }}
                            > Calças
                    </label>

                    <label class="checkbox-container">
                        <input
                            type="checkbox"
                            name="categoria[]"
                            value="bones"
                            {{ in_array('bones', request('categoria', [])) ? 'checked' : '' }}
                            > Bonés
                    </label>

                    <label class="checkbox-container">
                        <input
                            type="checkbox"
                            name="categoria[]"
                            value="acessorios"
                            {{ in_array('acessorios', request('categoria', [])) ? 'checked' : '' }}
                            > Acessórios
                    </label>
                </div>

                <div class="grupo-filtro">
                    <h4>Tamanho</h4>
                    @foreach (['PP', 'P', 'M', 'G', 'GG', 'G1', 'G2', 'G3', 'Babylook'] as $tamanho)
                        <label class="checkbox-container">
                            <input
                                type="checkbox"
                                name="tamanho[]"
                                value="{{ $tamanho }}"
                                {{ in_array($tamanho, request('tamanho', [])) ? 'checked' : '' }}
                            >{{ $tamanho }}
                        </label>
                    @endforeach
                </div>

                <div class="grupo-filtro">
                    <h4>Cor</h4>
                    @foreach (array_keys(config('produto.cores')) as $cor)
                        <label class="checkbox-container">
                            <input
                                type="checkbox"
                                name="cor[]"
                                value="{{ $cor }}"
                                {{ in_array($cor, request('cor', [])) ? 'checked' : '' }}
                            >{{ str_replace('-', ' ', $cor) }}
                        </label>
                    @endforeach
                </div>

                <div class="grupo-filtro">
                    <h4>Faixa de preço</h4>
                    <div class="slider-preco">
                        <input type="range" name="preco_max" min="0" max="{{ $precoMaximo }}" step="1" value="{{ request('preco_max', $precoMaximo) }}">
                        <div class="valores-preco">
                            <span>R$ 0</span>
                            <span>R$ {{ request('preco_max', $precoMaximo) }}</span>
                        </div>
                    </div>
                </div>

                <div class="grupo-filtro">
                    <h4>Disponibilidade</h4>
                    <label class="checkbox-container">
                        <input type="checkbox" name="estoque" value="1" {{ request('estoque') ? 'checked' : '' }}> Em estoque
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
                        <h2>
                            @if ($termo !== '')
                                Resultados para: <span>{{ $termo }}</span>
                            @else
                                Todos os produtos.
                            @endif
                        </h2>
                        <p class="contador-produtos">{{ $produtos->total() }} produto(s) encontrado(s)</p>
                    </div>

                    <div class="ordenacao-e-tags">
                        <div class="ordenar-por" >
                            <label>Ordenar por:</label>
                            <select name="ordenar" onchange="this.form.submit()">
                                <option value="relevantes"
                                    {{ request('ordenar', 'relevantes') == 'relevantes' ? 'selected' : '' }}>
                                    Mais relevantes
                                </option>
                                <option value="recentes"
                                    {{ request('ordenar') == 'recentes' ? 'selected' : '' }}>
                                    Mais recentes
                                </option>
                                <option value="menor_preco"
                                    {{ request('ordenar') == 'menor_preco' ? 'selected' : '' }}>
                                    Menor preço
                                </option>
                                <option value="maior_preco"
                                    {{ request('ordenar') == 'maior_preco' ? 'selected' : '' }}>
                                    Maior preço
                                </option>

                            </select>
                        </div>
                        <div class="botoes-ordenacao-rapida">
                            <button type="submit" name="ordenar" value="relevantes" class="btn-tag {{ request('ordenar', 'relevantes') == 'relevantes' ? 'active' : '' }}">Mais relevantes</button>
                            <button type="submit" name="ordenar" value="recentes" class="btn-tag {{ request('ordenar') == 'recentes' ? 'active' : '' }}">Mais recentes</button>
                            <button type="submit" name="ordenar" value="menor_preco" class="btn-tag {{ request('ordenar') == 'menor_preco' ? 'active' : '' }}">Menor preço</button>
                            <button type="submit" name="ordenar" value="maior_preco" class="btn-tag {{ request('ordenar') == 'maior_preco' ? 'active' : '' }}">Maior preço</button>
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
                                <button type="button" class="btn-favorito" aria-label="Adicionar aos favoritos">🤍</button>
                                <button type="button" class="btn-carrinho" aria-label="Adicionar ao carrinho">🛒</button>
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
        </form>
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
                    <li><a href="{{ route('tela.pesquisa', ['categoria' => ['camisetas']]) }}">Camisetas <span>›</span></a></li>
                    <li><a href="{{ route('tela.pesquisa', ['categoria' => ['jalecos']]) }}">Jalecos <span>›</span></a></li>
                    <li><a href="{{ route('tela.pesquisa', ['categoria' => ['moletons']]) }}">Moletons <span>›</span></a></li>
                    <li><a href="{{ route('tela.pesquisa', ['categoria' => ['calcas']]) }}">Calças <span>›</span></a></li>
                    <li><a href="{{ route('tela.pesquisa', ['categoria' => ['bones']]) }}">Bonés <span>›</span></a></li>
                    <li><a href="{{ route('tela.pesquisa', ['categoria' => ['acessorios']]) }}">Acessórios <span>›</span></a></li>
                    <li><a href="{{ route('tela.pesquisa', ['categoria' => ['recentes']]) }}">Novidades <span>›</span></a></li>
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

    <script>
        document.querySelectorAll('.filtros-sidebar input').forEach(function (campo){
            campo.addEventListener('change', function (){
                campo.form.submit();
            });
        });
    </script>

@endsection
