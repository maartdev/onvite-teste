@extends('layouts.app')

@section('sem_categorias', true)

@section('conteudo')
    <div class="mx-auto max-w-5xl px-6 py-10">

        <h1 class="text-3xl font-semibold text-slate-900">Meu carrinho</h1>

        @if (session('sucesso'))
            <div class="mt-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-green-800">
                {{ session('sucesso') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mt-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-red-800">
                @foreach ($errors->all() as $erro)
                    <p>{{ $erro }}</p>
                @endforeach
            </div>
        @endif

        @if (count($itens) === 0)

            <div class="mt-10 rounded-xl border border-gray-200 p-10 text-center">
                <p class="text-lg text-gray-600">Seu carrinho está vazio.</p>

                <a href="{{ route('vitrine') }}"
                   class="mt-5 inline-block rounded-lg bg-indigo-600 px-6 py-3 font-medium text-white hover:bg-indigo-700">
                    Continuar comprando
                </a>
            </div>

        @else

            <div class="mt-8 grid gap-8 lg:grid-cols-3">

                <section aria-label="Itens do carrinho"
                         class="divide-y divide-gray-200 rounded-xl border border-gray-200 lg:col-span-2">

                    @foreach ($itens as $item)
                        @php
                            $foto = $item->produto->imagens->firstWhere('principal', true) ?? $item->produto->imagens->first();
                        @endphp

                        <article class="flex gap-4 p-4">

                            <a href="{{ route('produto.mostrar', $item->produto) }}" class="shrink-0">
                                @if ($foto)
                                    <img src="{{ asset('storage/'.$foto->caminho) }}"
                                         alt="{{ $item->produto->nome_produto }}"
                                         class="h-28 w-24 rounded-lg object-cover">
                                @else
                                    <div class="h-28 w-24 rounded-lg bg-gray-100"></div>
                                @endif
                            </a>

                            <div class="flex flex-1 flex-col">

                                <div class="flex justify-between gap-4">
                                    <div>
                                        <h2 class="font-medium text-slate-900">
                                            <a href="{{ route('produto.mostrar', $item->produto) }}" class="hover:underline">
                                                {{ $item->produto->nome_produto }}
                                            </a>
                                        </h2>

                                        <p class="mt-1 text-sm text-gray-500">
                                            Tamanho: {{ $item->tamanho }}
                                            @if ($item->cor)
                                                · Cor: {{ str_replace('-', ' ', $item->cor) }}
                                            @endif
                                        </p>

                                        <p class="mt-1 text-sm text-gray-500">
                                            R$ {{ number_format($item->produto->preco, 2, ',', '.') }} cada
                                        </p>
                                    </div>

                                    <p class="font-semibold text-slate-900">
                                        R$ {{ number_format($item->subtotal, 2, ',', '.') }}
                                    </p>
                                </div>

                                <div class="mt-auto flex items-center justify-between pt-3">

                                    <form action="{{ route('carrinho.atualizar', $item->chave) }}" method="POST"
                                          class="flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')

                                        <label for="qtd-{{ $item->chave }}" class="text-sm text-gray-600">Qtd.</label>

                                        <input id="qtd-{{ $item->chave }}"
                                               type="number"
                                               name="quantidade"
                                               value="{{ $item->quantidade }}"
                                               min="1"
                                               max="{{ max(1, $item->produto->estoque) }}"
                                               class="w-16 rounded-lg border border-gray-300 px-2 py-1 text-center">

                                        <button type="submit"
                                                class="cursor-pointer text-sm font-medium text-indigo-600 hover:underline">
                                            Atualizar
                                        </button>
                                    </form>

                                    <form action="{{ route('carrinho.remover', $item->chave) }}" method="POST">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="cursor-pointer text-sm text-red-600 hover:underline">
                                            Remover
                                        </button>
                                    </form>

                                </div>

                            </div>

                        </article>
                    @endforeach

                </section>

                <aside class="h-fit rounded-xl border border-gray-200 p-6">

                    <h2 class="text-lg font-semibold text-slate-900">Resumo do pedido</h2>

                    <div class="mt-4 flex justify-between text-gray-600">
                        <span>Itens</span>
                        <span>{{ $totalItens }}</span>
                    </div>

                    <div class="mt-3 flex justify-between border-t border-gray-200 pt-3 text-xl font-semibold text-slate-900">
                        <span>Total</span>
                        <span>R$ {{ number_format($total, 2, ',', '.') }}</span>
                    </div>

                    <a href="{{ route('pagamento') }}" class="mt-6 block w-full rounded-lg bg-indigo-600 px-6 py-3 text-center font-medium text-white hover:bg-indigo-700">
                        Finalizar compra
                    </a>

                    <a href="{{ route('vitrine') }}"
                       class="mt-3 block text-center text-sm text-indigo-600 hover:underline">
                        Continuar comprando
                    </a>

                </aside>

            </div>

        @endif

    </div>
@endsection
