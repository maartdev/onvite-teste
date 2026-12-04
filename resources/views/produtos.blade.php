
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Onvit-e | Produtos</title>

    @vite('resources/css/produtos.css')

    <!-- Fonte -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <!-- Ícones -->
    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body>

<div class="dashboard">

    <aside class="sidebar">

        <div class="logo">
            onvit-e
        </div>

        <nav class="menu">

            <a href="{{ route('adm.dashboard') }}" class="menu-item">
                <i data-lucide="house"></i>
                <span>Início</span>
            </a>

            <a href="{{ route('adm.produtos') }}" class="menu-item active">
                <i data-lucide="package"></i>
                <span>Produtos</span>
            </a>

            <a href="{{ route('adm.aprovacoes') }}" class="menu-item">
                <i data-lucide="badge-check"></i>
                <span>Aprovações</span>
            </a>

            <a href="{{ route('adm.relatorios') }}" class="menu-item">
                <i data-lucide="hand-coins"></i>
                <span>Relatórios</span>
            </a>

        </nav>

    </aside>

    <main class="main-content">

        <header class="top-header">

            <div class="page-title">

                <i data-lucide="package"></i>

                <h1>Produtos</h1>

            </div>

            <div class="user-profile">

                <div class="profile-logo">

                    <img src="{{ asset('img/logo.png') }}"
                         alt="Logo NANABOROK">

                </div>

                <div class="profile-info">

                    <strong>NANABOROK</strong>
                    <span>Minha conta</span>

                </div>

                <i data-lucide="chevron-down"></i>

            </div>

        </header>

        <section class="toolbar">

            <form class="filters" method="GET" action="{{ route('adm.produtos') }}">

                <div class="search-box">

                    <input
                        type="search"
                        name="busca"
                        value="{{ $busca }}"
                        placeholder="Pesquisar produtos"
                        aria-label="Pesquisar produtos">

                </div>


                <div class="category-filter">

                    <select name="categoria" aria-label="Filtrar por categoria" onchange="this.form.submit()">

                        <option value="">Todas as categorias</option>
                        @foreach (config('produto.categorias') as $valor => $nome)
                            <option value="{{ $valor }}" {{ $categoria === $valor ? 'selected' : ''}}>{{ $nome }}</option>
                        @endforeach

                    </select>

                </div>

            </form>


            <a href="{{ route('adm.cadProduto') }}" class="add-product">

                <i data-lucide="plus"></i>

                <span>Adicionar produto</span>

            </a>

        </section>

        <section class="products-section">

            <div class="table-container">

                <table class="products-table">

                    <thead>

                        <tr>
                            <th>Produto</th>
                            <th>Categoria</th>
                            <th>Preço</th>
                            <th>Estoque</th>
                            <th>Status</th>
                            <th>Data de publicação</th>
                            <th>Ações</th>
                        </tr>

                    </thead>


                    <tbody>

                        @forelse ($produtos as $produto)
                            <tr>
                                <td class="product-name">
                                    <strong>{{ $produto->nome_produto }}</strong>
                                    <span>{{ str($produto->desc_produto ?? '')->limit(40) }}</span>
                                </td>

                                <td>
                                    @if ($produto->categoria)
                                        <span class="category-tag">
                                            {{ config('produto.categorias')[$produto->categoria] ?? ucfirst($produto->categoria) }}
                                        </span>
                                    @else
                                        -
                                    @endif
                                </td>

                                <td>R$ {{ number_format($produto->preco, 2, ',', '.') }}</td>

                                <td>{{ $produto->estoque }}</td>

                                <td>
                                    @if ($produto->estoque > 0)
                                        <span class="status published">✓ Publicado</span>
                                    @else
                                        <span class="status out">✕ Sem estoque</span>
                                    @endif
                                </td>

                                <td>{{ $produto->created_at?->format('d/m/y') ?? '-' }}</td>

                                <td class="actions">
                                    <a href="{{ route('adm.editarProduto', $produto) }}">
                                        <i data-lucide="pencil"></i>
                                        Editar
                                    </a>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">Nenhum produto encontrado.</td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

            @if ($produtos->hasPages())
                <nav class="paginacao-admin" aria-label="Paginação">
                    @if ($produtos->onFirstPage())
                        <span class="desativado">‹ Anterior</span>
                    @else
                        <a href="{{ $produtos->previousPageUrl() }}">‹ Anterior</a>
                    @endif

                    <span>Página {{ $produtos->currentPage() }} de {{ $produtos->lastPage() }}</span>

                    @if ($produto->hasMorePages())
                        <a href="{{ $produtos->nextPageUrl() }}">Próxima ›</a>
                    @else
                        <span class="desativado">Próxima ›</span>
                    @endif
                </nav>
            @endif

        </section>

    </main>

</div>

<script>
    lucide.createIcons();
</script>

</body>
</html>
