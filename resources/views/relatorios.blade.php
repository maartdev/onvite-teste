<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Onvit-e | Relatórios</title>

    @vite('resources/css/relatorios.css')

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

            <a href="{{ route('adm.aprovacoes') }}" class="menu-item">
                <i data-lucide="badge-check"></i>
                <span>Aprovações</span>
            </a>

            <a href="{{ route('adm.relatorios') }}" class="menu-item active">
                <i data-lucide="hand-coins"></i>
                <span>Relatórios</span>
            </a>

        </nav>

    </aside>


    <main class="main-content">

        <header class="top-header">

            <div class="page-heading">

                <div class="heading-icon">
                    <i data-lucide="hand-coins"></i>
                </div>

                <div>
                    <h1>Relatórios</h1>

                    <p>
                        Acompanhe o desempenho da sua loja e gerencie seus documentos.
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


        <form class="report-filters" method="GET" action="{{ route('adm.relatorios') }}">

            <label class="search-box">

                <i data-lucide="search"></i>

                <input
                    type="text"
                    name="busca"
                    value="{{ $busca }}"
                    placeholder="Pesquisar relatórios"
                    aria-label="Pesquisar relatórios"
                >

            </label>


            <select class="filter-select" name="periodo" aria-label="Período" onchange="this.form.submit()">

                @foreach ($periodos as $valor => $nome)
                    <option value="{{ $valor }}" @selected($periodo === $valor)>Período: {{ mb_strtolower($nome) }}</option>
                @endforeach

            </select>


            <select class="filter-select" name="tipo" aria-label="Tipo de relatório" onchange="this.form.submit()">

                <option value="">Tipo de relatório</option>

                @foreach ($tipos as $valor => $nome)
                    <option value="{{ $valor }}" @selected($tipo === $valor)>{{ $nome }}</option>
                @endforeach

            </select>

        </form>

        <section class="statistics">

            <div class="stat-card generated">

                <span class="stat-title">
                    Relatórios gerados
                </span>

                <strong class="stat-number">
                    {{ str_pad($estatisticas['gerados_periodo'], 2, '0', STR_PAD_LEFT) }}
                </strong>

                <span class="stat-description">
                    salvos no período
                </span>

            </div>


            <div class="stat-card saved">

                <span class="stat-title">
                    Documentos salvos
                </span>

                <strong class="stat-number">
                    {{ str_pad($estatisticas['documentos'], 2, '0', STR_PAD_LEFT) }}
                </strong>

                <span class="stat-description">
                    {{ $estatisticas['novos_hoje'] }} {{ $estatisticas['novos_hoje'] === 1 ? 'novo' : 'novos' }} hoje
                </span>

            </div>


            <div class="stat-card sales">

                <span class="stat-title">
                    Vendas analisadas
                </span>

                <strong class="stat-number">
                    {{ $estatisticas['vendas'] }}
                </strong>

                <span class="stat-description">
                    @if ($estatisticas['variacao_vendas'] === null)
                        sem vendas no período anterior
                    @else
                        {{ $estatisticas['variacao_vendas'] >= 0 ? '+' : '' }}{{ number_format($estatisticas['variacao_vendas'], 1, ',', '.') }}% no período
                    @endif
                </span>

            </div>


            <div class="stat-card download">

                <span class="stat-title">
                    Último documento
                </span>

                <strong class="stat-number">
                    {{ $estatisticas['ultimo_documento'] }}
                </strong>

                <span class="stat-description">
                    {{ $estatisticas['ultimo_documento_nome'] }}
                </span>

            </div>

        </section>


        @if (session('sucesso'))
            <p class="aviso aviso-sucesso" role="status">{{ session('sucesso') }}</p>
        @endif


        <!-- RELATÓRIOS RECENTES -->
        <section class="recent-reports">

            <div class="section-heading">

                <h2>Relatórios recentes</h2>

                <p>
                    Consulte, visualize, baixe ou salve seus documentos.
                </p>

            </div>


            <!-- TABELA -->
            <div class="table-container">

                <table class="reports-table">

                    <thead>

                        <tr>

                            <th>Nome do relatório</th>
                            <th>Tipo</th>
                            <th>Período</th>
                            <th>Status</th>
                            <th>Atualizado em</th>
                            <th>Ações</th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse ($relatorios as $relatorio)
                            <tr>

                                <td>
                                    <div class="report-name">
                                        <strong>{{ $relatorio->nome }}</strong>
                                    </div>
                                </td>

                                <td>{{ $relatorio->rotulo }}</td>

                                <td>{{ $relatorio->periodo }}</td>

                                <td>
                                    @if ($relatorio->total_linhas > 0)
                                        <span class="status completed">
                                            ✓ Concluído
                                        </span>
                                    @else
                                        <span class="status processing">
                                            ● Sem dados
                                        </span>
                                    @endif
                                </td>

                                <td>{{ $relatorio->atualizado_em }}</td>

                                <td>

                                    <div class="actions">

                                        <a href="{{ route('adm.relatorios', ['periodo' => $periodo, 'tipo' => $tipo ?: null, 'busca' => $busca ?: null, 'ver' => $relatorio->tipo]) }}#previa" class="btn-view">
                                            Visualizar
                                        </a>

                                        <a href="{{ route('adm.relatorios.baixar', ['tipo' => $relatorio->tipo, 'periodo' => $periodo]) }}" class="btn-download">
                                            Baixar
                                        </a>

                                        <form method="POST" action="{{ route('adm.relatorios.salvar', $relatorio->tipo) }}">
                                            @csrf
                                            <input type="hidden" name="periodo" value="{{ $periodo }}">

                                            <button type="submit" class="btn-save">
                                                Salvar
                                            </button>
                                        </form>

                                    </div>

                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="sem-resultados">Nenhum relatório encontrado.</td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

                <div class="pagination-container">

                    <span class="pagination-info">
                        Mostrando {{ $relatorios->count() }} {{ $relatorios->count() === 1 ? 'relatório' : 'relatórios' }}
                    </span>

                </div>

            </div>

        </section>


        @if ($previa)
            <section class="recent-reports previa" id="previa">

                <div class="previa-heading">

                    <div class="section-heading">

                        <h2>{{ $previa['nome'] }}</h2>

                        <p>
                            {{ count($previa['linhas']) }} {{ count($previa['linhas']) === 1 ? 'registro' : 'registros' }} · {{ $periodos[$periodo] }}
                        </p>

                    </div>

                    <a href="{{ route('adm.relatorios', ['periodo' => $periodo, 'tipo' => $tipo ?: null, 'busca' => $busca ?: null]) }}" class="previa-fechar" aria-label="Fechar visualização">
                        <i data-lucide="x"></i>
                    </a>

                </div>

                <div class="table-container">

                    <table class="reports-table">

                        <thead>
                            <tr>
                                @foreach ($previa['colunas'] as $coluna)
                                    <th>{{ $coluna }}</th>
                                @endforeach
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($previa['linhas'] as $linha)
                                <tr>
                                    @foreach ($linha as $valor)
                                        <td>{{ $valor }}</td>
                                    @endforeach
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ count($previa['colunas']) }}" class="sem-resultados">Nenhum registro neste período.</td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>

                </div>

            </section>
        @endif


        <section class="documents">

            <div class="documents-heading">

                <div class="section-heading">

                    <h2>Documentos</h2>

                    <p>
                        Relatórios salvos para consultar depois.
                    </p>

                </div>

            </div>


            <div class="documents-list">

                @forelse ($documentos->take(4) as $documento)
                    <div class="document-card">

                        <div class="document-icon">
                            <i data-lucide="file-spreadsheet"></i>
                        </div>

                        <div class="document-info">

                            <strong title="{{ $documento->nome }}">
                                {{ $documento->nome }}
                            </strong>

                            <span>
                                CSV · {{ $documento->tamanho }} · {{ $documento->salvo_em->format('d/m/Y H:i') }}
                            </span>

                        </div>

                        <a href="{{ route('adm.relatorios.documento', $documento->arquivo) }}" class="document-download" aria-label="Baixar {{ $documento->nome }}">
                            <i data-lucide="download"></i>
                        </a>

                    </div>
                @empty
                    <p class="sem-documentos">Nenhum documento salvo ainda. Use "Salvar" em um relatório.</p>
                @endforelse

            </div>

        </section>

    </main>

</div>


<script>
    lucide.createIcons();
</script>

</body>
</html>
