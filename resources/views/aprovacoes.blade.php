<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Onvit-e | Aprovações</title>

    @vite('resources/css/aprovacoes.css')

    <!-- Fonte Roboto -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Lucide Icons -->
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

            <a href="{{ route('adm.produtos') }}" class="menu-item">
                <i data-lucide="package"></i>
                <span>Produtos</span>
            </a>

            <a href="{{ route('adm.aprovacoes') }}" class="menu-item active">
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

            <div class="page-heading">

                <div class="heading-icon">
                    <i data-lucide="badge-check"></i>
                </div>

                <div>
                    <h1>Aprovações</h1>

                    <p>
                        Analise as sugestões dos clientes e decida quais ideias serão publicadas.
                    </p>
                </div>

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

        <section class="statistics">

            <div class="stat-card pending">

                <span class="stat-title">Pendentes de análise</span>

                <strong class="stat-number">{{ str_pad($estatisticas['pendentes'], 2, '0', STR_PAD_LEFT) }}</strong>

                <span class="stat-description">
                    aguardando decisão
                </span>

            </div>


            <div class="stat-card achieved">

                <span class="stat-title">Meta atingida</span>

                <strong class="stat-number">{{ str_pad($estatisticas['meta_atingida'], 2, '0', STR_PAD_LEFT) }}</strong>

                <span class="stat-description">
                    prontas para produzir
                </span>

            </div>


            <div class="stat-card fundraising">

                <span class="stat-title">Em arrecadação</span>

                <strong class="stat-number">{{ str_pad($estatisticas['em_arrecadacao'], 2, '0', STR_PAD_LEFT) }}</strong>

                <span class="stat-description">
                    em andamento
                </span>

            </div>


            <div class="stat-card rejected">

                <span class="stat-title">Rejeitadas</span>

                <strong class="stat-number">{{ str_pad($estatisticas['rejeitadas_mes'], 2, '0', STR_PAD_LEFT) }}</strong>

                <span class="stat-description">
                    neste mês
                </span>

            </div>

        </section>

        <section class="suggestions">

            <div class="section-heading">

                <h2>Sugestões dos clientes</h2>

                <p>
                    Defina a meta de apoiadores e o preço para publicar uma ideia em Projetos.
                </p>

            </div>

            @if (session('sucesso'))
                <p class="aviso aviso-sucesso" role="status">{{ session('sucesso') }}</p>
            @endif

            @if ($errors->any())
                <p class="aviso aviso-erro" role="alert">{{ $errors->first() }}</p>
            @endif

            <form class="filters" method="GET" action="{{ route('adm.aprovacoes') }}">

                <label class="search-box">

                    <i data-lucide="search"></i>

                    <input
                        type="text"
                        name="busca"
                        value="{{ $busca }}"
                        placeholder="Pesquisar sugestões ou clientes"
                        aria-label="Pesquisar sugestões"
                    >

                </label>

                <select class="filter-select" name="estilo" aria-label="Filtrar por estilo" onchange="this.form.submit()">

                    <option value="">Todos os estilos</option>

                    @foreach (['casual' => 'Casual', 'esportivo' => 'Esportivo', 'social' => 'Social', 'alternativo' => 'Alternativo', 'streetwear' => 'Streetwear', 'minimalista' => 'Minimalista'] as $valor => $nome)
                        <option value="{{ $valor }}" @selected($estilo === $valor)>{{ $nome }}</option>
                    @endforeach

                </select>

                <select class="filter-select" name="status" aria-label="Filtrar por status" onchange="this.form.submit()">

                    <option value="">Todos os status</option>

                    @foreach (['pendente' => 'Pendentes', 'andamento' => 'Em andamento', 'meta' => 'Meta atingida', 'negada' => 'Rejeitadas'] as $valor => $nome)
                        <option value="{{ $valor }}" @selected($status === $valor)>{{ $nome }}</option>
                    @endforeach

                </select>

            </form>


            <div class="table-container">

                <table class="suggestions-table">

                    <thead>

                        <tr>
                            <th>Sugestão</th>
                            <th>Cliente</th>
                            <th>Meta</th>
                            <th>Apoios</th>
                            <th>Status</th>
                            <th>Ações</th>
                        </tr>

                    </thead>


                    <tbody>

                        @forelse ($sugestoes as $sugestao)
                            @php
                                $metaAtingida = $sugestao->status === 'aprovada' && $sugestao->liberada_em !== null;
                                $percentual = $sugestao->meta ? min(100, round($sugestao->apoiantes_count / $sugestao->meta * 100)) : 0;
                            @endphp

                            <tr>

                                <td>
                                    <div class="suggestion-name">
                                        <strong>{{ $sugestao->pedido?->titulo_ideia ?? 'Pedido removido' }}</strong>
                                        <span>Sugestão #{{ $sugestao->id }} · {{ ucfirst($sugestao->pedido?->estilo ?? '') }}</span>
                                    </div>
                                </td>

                                <td>{{ $sugestao->pedido?->cliente?->nome ?? '—' }}</td>

                                <td class="goal-value">
                                    @if ($sugestao->meta)
                                        {{ $sugestao->meta }} apoios
                                        <span class="goal-price">R$ {{ number_format($sugestao->preco, 2, ',', '.') }}</span>
                                    @else
                                        —
                                    @endif
                                </td>

                                <td>
                                    @if ($sugestao->meta)
                                        <div class="support-info">

                                            <span>{{ $sugestao->apoiantes_count }} / {{ $sugestao->meta }}</span>

                                            <div class="progress-bar">
                                                <div @class(['progress', 'green' => $metaAtingida, 'purple' => ! $metaAtingida]) style="width: {{ $percentual }}%;"></div>
                                            </div>

                                        </div>
                                    @else
                                        —
                                    @endif
                                </td>

                                <td>
                                    @if ($sugestao->status === 'pendente')
                                        <span class="status pending-status">Pendente</span>
                                    @elseif ($sugestao->status === 'negada')
                                        <span class="status rejected-status">Rejeitada</span>
                                    @elseif ($metaAtingida)
                                        <span class="status achieved-status">Meta atingida</span>
                                    @else
                                        <span class="status ongoing">Em andamento</span>
                                    @endif
                                </td>

                                <td>

                                    <div class="actions">

                                        @if ($sugestao->status === 'pendente')

                                            <form method="POST" action="{{ route('adm.aprovacoes.aprovar', $sugestao) }}" class="form-aprovar">
                                                @csrf
                                                @method('PATCH')

                                                <input type="number" name="meta" min="1" placeholder="Meta" aria-label="Meta de apoiadores" required>
                                                <input type="number" name="preco" min="0.01" step="0.01" placeholder="Preço" aria-label="Preço (R$)" required>

                                                <button type="submit" class="btn-approve">
                                                    Aprovar
                                                </button>
                                            </form>

                                            <form method="POST" action="{{ route('adm.aprovacoes.rejeitar', $sugestao) }}"
                                                  onsubmit="return confirm('Rejeitar esta sugestão?')">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit" class="btn-reject">
                                                    Rejeitar
                                                </button>
                                            </form>

                                        @elseif ($sugestao->status === 'aprovada')

                                            <a href="{{ route('projetos') }}" class="btn-open">
                                                Abrir
                                            </a>

                                        @else
                                            —
                                        @endif

                                    </div>

                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="sem-resultados">Nenhuma sugestão encontrada.</td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

                <div class="pagination-container">

                    <span class="pagination-info">
                        @if ($sugestoes->total() > 0)
                            Mostrando {{ $sugestoes->firstItem() }} a {{ $sugestoes->lastItem() }} de {{ $sugestoes->total() }}
                        @else
                            Mostrando 0 a 0
                        @endif
                    </span>

                    <div class="pagination-controls">

                        @if ($sugestoes->onFirstPage())
                            <span class="pagination-arrow disabled" aria-disabled="true">
                                <i data-lucide="chevron-left"></i>
                            </span>
                        @else
                            <a href="{{ $sugestoes->previousPageUrl() }}" class="pagination-arrow" aria-label="Página anterior">
                                <i data-lucide="chevron-left"></i>
                            </a>
                        @endif

                        <span class="pagination-number active">
                            {{ $sugestoes->currentPage() }}
                        </span>

                        @if ($sugestoes->hasMorePages())
                            <a href="{{ $sugestoes->nextPageUrl() }}" class="pagination-arrow" aria-label="Próxima página">
                                <i data-lucide="chevron-right"></i>
                            </a>
                        @else
                            <span class="pagination-arrow disabled" aria-disabled="true">
                                <i data-lucide="chevron-right"></i>
                            </span>
                        @endif

                    </div>

                </div>

            </div>

        </section>

    </main>

</div>


<script>
    lucide.createIcons();
</script>

</body>
</html>
