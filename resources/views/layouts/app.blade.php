<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Onvit-e')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @yield('pagina_css')
</head>
<body class="bg-white text-slate-900">
    <header>
        {{-- [1/3] margin = espaço de fora de um item. gap = espaço entre os itens, definido pelo pai. --}}
        <div aria-label="Ícones + Barra de Pesquisa" class="flex items-center gap-4 px-10">

            <div>
                <a href="{{ route('vitrine') }}">
                    <img src="{{ asset('img/logo.png') }}" alt="Nana Borok Confecções" class="h-15">
                </a>
            </div>

            <div class="flex-1">
                <form method="get" role="search" action="{{ route('tela.pesquisa') }}"
                    class="flex items-center gap-3 rounded-full border border-gray-400 px-4 py-2 focus-within:ring-2 focus-within:ring-indigo-500">
                    <button type="submit" aria-label="Pesquisar" class="cursor-pointer">
                        <x-heroicon-s-magnifying-glass class="w-5 h-5 text-gray-500 hover:text-gray-700" />
                    </button>
                    <input id="search-input" type="text" name="pesquisa" placeholder="O que você procura?"
                        aria-label="Pesquisar produtos"
                        class="flex-1 focus:outline-none placeholder:text-gray-500 placeholder:font-medium">
                </form>
            </div>

            <div>
                <div class="flex items-center gap-4">
                    <button type="button" aria-label="Notificações" class="cursor-pointer">
                        <x-heroicon-s-bell class="w-7 h-7 text-gray-500 hover:text-gray-700" />
                    </button>

                    <a href="{{ route('carrinho.index') }}" aria-label="Carrinho" class="relative">
                        <x-heroicon-s-shopping-cart class="w-7 h-7 text-gray-500 hover:text-gray-700" />

                        @php
                            $qtdCarrinho = collect(session('carrinho', []))->sum('quantidade');
                        @endphp

                        @if ($qtdCarrinho > 0)
                            <span class="absolute -right-2 -top-2 rounded-full bg-indigo-600 px-1.5 text-xs font-medium text-white">
                                {{ $qtdCarrinho }}
                            </span>
                        @endif

                    </a>

                    <a href="{{ route('perfil') }}" aria-label="Meu perfil" class="ml-4 cursor-pointer">
                        <img src="{{ asset('img/icone-perfil.jpg') }}" alt="" class="h-10 rounded-full">
                    </a>
                </div>
            </div>
        </div>

        {{-- [2/3] --}}
        <nav aria-label="Menu principal">
            <ul class="flex items-center justify-center gap-20 border-b border-gray-300 py-3">
                <li>
                    <a href="{{ route('vitrine') }}" @class(['text-2xl hover:text-indigo-600', 'font-medium text-indigo-600' => request()->routeIs('vitrine')])>Home</a>
                </li>

                <li>
                    <a href="{{ route('projetos') }}"
                    @class(['text-2xl hover:text-indigo-600', 'font-medium text-indigo-600' => request()->routeIs('projetos')])>
                        Projetos
                    </a>
                </li>

                <li>
                    <a href="{{ route('personalizacao') }}" @class(['text-2xl hover:text-indigo-600', 'font-medium text-indigo-600' => request()->routeIs('personalizacao')])>Personalize sua roupa</a>
                </li>

                <li>
                    <a href="{{ route('sobrenos') }}" @class(['text-2xl hover:text-indigo-600', 'font-medium text-indigo-600' => request()->routeIs('sobrenos')])>Sobre nós</a>
                </li>

            </ul>
        </nav>

        {{-- [3/3] | Ativar e Desativar (Execute isso ao menos se a condição for verdadeira) --}}
        @unless (View::hasSection('sem_categorias'))
            <nav aria-label="Categorias" class="flex items-center justify-center gap-30 text-gray-800">
                @foreach (config('produto.categorias') as $valor => $nome)
                    <a href="{{ route('tela.pesquisa', ['categoria' => [$valor]]) }}">{{ $nome }}</a>
                @endforeach
                <a href="{{ route('tela.pesquisa', ['ordenar' => 'recentes']) }}">Novidades</a>
            </nav>
        @endunless
    </header>

    @yield('conteudo')

</body>
</html>
