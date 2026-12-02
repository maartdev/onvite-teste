@extends('layouts.app')

@section('conteudo')

    {{-- BREADCRUMB --}}
    <nav class='flex items-center gap-2 px-6 py-2 text-xs text-gray-600'>
        <a href="#" class='hover:underline'>Sugestões</a>
        <x-heroicon-o-chevron-right class='size-3'/>
        <a href="#" class='hover:underline'>Em andamento</a>
        <x-heroicon-o-chevron-right class='size-3'/>
        <span class='font-semibold text-blue-950'>Jaqueta Engenharia (Verde e Preta)</span>
    </nav>

    {{-- BANNER: barra de progresso + título + imagem + card de apoio --}}
    <section class='bg-[radial-gradient(ellipse_at_center,#4a6fd8_0%,#ffffff_100%)] px-6 py-6'>

        {{-- Barra de progresso (75,67% fixo por enquanto) --}}
        <div class='mx-auto max-w-3xl'>
            <div class='relative h-2 rounded-full bg-white'>
                <div class='h-2 rounded-full bg-blue-700' style='width: 75.67%'></div>
                <div class='absolute top-1/2 size-4 -translate-x-1/2 -translate-y-1/2 rounded-full bg-blue-700' style='left: 75.67%'></div>
            </div>
        </div>

        <h1 class='mt-3 text-center text-3xl font-bold text-white'>Jaqueta Engenharia (Verde e Preta)</h1>

        <div class='mx-auto mt-6 flex max-w-5xl items-start justify-center gap-12'>

            {{-- Esquerda: imagem + autor --}}
            <div>
                <img src="" alt="Jaqueta Engenharia" class='size-72 rounded-2xl bg-gray-300 object-cover'>
                <div class='mt-1 flex items-center gap-2 text-sm'>
                    <x-heroicon-s-user-circle class='size-6 text-gray-400'/>
                    <span>Por <span class='font-bold'>DemolidorDeSonhos123</span></span>
                </div>
            </div>

            {{-- Direita: card branco --}}
            <div class='w-[28rem] rounded-3xl bg-white p-6 text-center shadow-lg'>
                <p class='text-sm text-gray-500'>Apoie até 17/10/2026 às 23:59.</p>

                <p class='mt-4 text-4xl font-bold'>5 dias</p>
                <p class='text-sm text-gray-500'>Restantes para apoiar</p>

                <p class='mt-4 text-sm italic font-semibold'>
                    23 de 30 pessoas apoiaram esse projeto (75,67%)
                </p>
                <x-heroicon-s-user-plus class='mx-auto mt-1 size-5'/>

                {{-- Botão principal --}}
                <a href="#" class='mt-4 block rounded-lg bg-blue-700 py-3 font-semibold text-white hover:bg-blue-800'>
                    Apoiar projeto (mínimo R$ 16,00)
                </a>

                {{-- Botões secundários --}}
                <div class='mt-3 grid grid-cols-2 gap-3'>
                    <button type='button' class='flex cursor-pointer items-center justify-center gap-2 rounded-lg bg-gray-200 py-3 text-sm hover:bg-gray-300'>
                        <x-heroicon-o-heart class='size-6'/>
                        Curtir projeto
                    </button>

                    <button type='button' class='flex cursor-pointer items-center justify-center gap-2 rounded-lg bg-gray-200 py-3 text-sm hover:bg-gray-300'>
                        <x-heroicon-o-paper-airplane class='size-6'/>
                        Compartilhar
                    </button>
                </div>
            </div>
        </div>
    </section>

    {{-- ESPECIFICAÇÕES DO PRODUTO --}}
    <section class='py-8'>
        <h2 class='border-b border-gray-300 pb-6 text-center text-3xl font-bold text-blue-700'>
            Especificações do produto
        </h2>

        {{-- 5 colunas: as duas primeiras (textos longos) são mais largas --}}
        <div class='mx-auto mt-10 grid max-w-6xl grid-cols-[2fr_2fr_1fr_1fr_1fr] gap-6 rounded-3xl bg-gradient-to-r from-indigo-200 to-white p-8 text-center'>

            <div>
                <h3 class='font-bold'>Observações</h3>
                <p class='mt-2 text-sm'>
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.
                </p>
            </div>

            <div>
                <h3 class='font-bold'>Detalhes</h3>
                <p class='mt-2 text-sm'>
                    Blusa confeccionada em poliéster, com gola em V e mangas longas, oferecendo um visual elegante e versátil, ideal para diferentes ocasiões.
                </p>
            </div>

            <div>
                <h3 class='font-bold'>Estampa</h3>
                <p class='mt-2 text-sm'>Gráfica</p>
            </div>

            <div>
                <h3 class='font-bold'>Estilo</h3>
                <p class='mt-2 text-sm'>Casual</p>
            </div>

            <div>
                <h3 class='font-bold'>Cor</h3>
                <p class='mt-2 text-sm'>Preto/Verde</p>
            </div>
        </div>
    </section>
@endsection