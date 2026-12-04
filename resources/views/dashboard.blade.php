
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Onvit-e | Dashboard</title>
    @vite('resources/css/dashboard.css')

    <!-- Fontes -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;600;700;800&display=swap" rel="stylesheet">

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

            <a href="{{ route('adm.dashboard') }}" class="menu-item active">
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

            <a href="{{ route('adm.relatorios') }}" class="menu-item">
                <i data-lucide="hand-coins"></i>
                <span>Relatórios</span>
            </a>

        </nav>

    </aside>

    <main class="main-content">

        <header class="header">

            <div class="welcome">

                <h1>
                    Olá, Nanaborok seja bem-vindo<br>
                    ao seu dashboard
                </h1>

                <p>
                    Acompanhe seus dados e gerencie sua loja com facilidade.
                </p>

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

        <section class="stats">

            <div class="stat-card">
                <div class="stat-number">{{ str_pad($estatisticas['produtos_ativos'], 2, '0', STR_PAD_LEFT) }}</div>
                <div class="stat-label">Produtos ativos</div>
            </div>

            <div class="stat-card">
                <div class="stat-number">{{ str_pad($estatisticas['aprovacoes'], 2, '0', STR_PAD_LEFT) }}</div>
                <div class="stat-label">Aprovações pendentes</div>
            </div>

            <div class="stat-card">
                <div class="stat-number">{{ str_pad($estatisticas['vendas'], 2, '0', STR_PAD_LEFT) }}</div>
                <div class="stat-label">Vendas no período</div>
            </div>

            <div class="stat-card">
                <div class="stat-number">{{ str_pad($estatisticas['visitas'], 2, '0', STR_PAD_LEFT) }}</div>
                <div class="stat-label">Visitas à vitrine</div>
            </div>

        </section>

        <section class="dashboard-grid">

            <div class="activities">

                <h2>Atividades recentes</h2>

                <div class="activity-list">

                    @forelse ($atividades as $atividade)
                        <div class='activity'>
                            <div class="activity-icon {{ $atividade['alerta'] ? 'warning' : '' }}">
                                <i data-lucide="{{ $atividade['icone'] }}"></i>
                            </div>

                            <div class="activity-info">
                                <strong>{{ $atividade['titulo'] }}</strong>
                                <p>{{ $atividade['texto'] }}</p>
                            </div>

                            <span class="activity-time">{{ $atividade['quando']->locale('pt_BR')->diffForHumans() }}</span>

                            <i data-lucide="chevron-right" class="arrow"></i>
                        </div>
                    @empty
                        <p>Nenhuma atividade recente</p>
                    @endforelse

                </div>

            </div>

            <div class="quick-access">

                <h2>Acesso rápido</h2>

                <a href="{{ route('adm.cadProduto') }}" class="quick-button">
                    <i data-lucide="plus"></i>
                    <span>Adicionar produto</span>
                </a>

                <a href="#" class="quick-button">
                    <i data-lucide="refresh-cw"></i>
                    <span>Revisar aprovações</span>
                </a>

                <a href="#" class="quick-button">
                    <i data-lucide="eye"></i>
                    <span>Ver relatórios</span>
                </a>

            </div>

        </section>

    </main>

</div>

<script>
    lucide.createIcons();
</script>

</body>
</html>
