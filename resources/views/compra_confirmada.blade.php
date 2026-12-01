@extends('layouts.app')

@section('sem_categorias', true)

@section('conteudo')
    <div class="mx-auto max-w-3xl px-6 py-10">

        <div class="rounded-xl border border-green-200 bg-green-50 p-6">
            <h1 class="text-2xl font-semibold text-green-900">Pedido #{{ $compra->id }} realizado!</h1>
            <p class="mt-1 text-green-800">
                Obrigado pela compra, {{ $compra->nome }}.
                Status: {{ ucfirst(str_replace('_', ' ', $compra->status)) }}.
            </p>
        </div>

        <section class="mt-8 rounded-xl border border-gray-200">
            <h2 class="border-b border-gray-200 px-5 py-3 text-lg font-semibold">Itens</h2>

            <div class="divide-y divide-gray-200">
                @foreach ($compra->itens as $item)
                    <div class="flex justify-between gap-4 px-5 py-4">
                        <div>
                            <p class="font-medium text-slate-900">{{ $item->nome_produto }}</p>
                            <p class="text-sm text-gray-500">
                                Tamanho: {{ $item->tamanho }}
                                @if ($item->cor)
                                    · Cor: {{ str_replace('-', ' ', $item->cor) }}
                                @endif
                                · {{ $item->quantidade }} × R$ {{ number_format($item->preco_unitario, 2, ',', '.') }}
                            </p>
                        </div>

                        <p class="font-medium text-slate-900">
                            R$ {{ number_format($item->subtotal, 2, ',', '.') }}
                        </p>
                    </div>
                @endforeach
            </div>

            <div class="space-y-1 border-t border-gray-200 px-5 py-4 text-gray-600">
                <div class="flex justify-between">
                    <span>Subtotal</span>
                    <span>R$ {{ number_format($compra->subtotal, 2, ',', '.') }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Frete</span>
                    <span>R$ {{ number_format($compra->frete, 2, ',', '.') }}</span>
                </div>
                <div class="flex justify-between pt-2 text-xl font-semibold text-slate-900">
                    <span>Total</span>
                    <span>R$ {{ number_format($compra->total, 2, ',', '.') }}</span>
                </div>
            </div>
        </section>

        <div class="mt-6 grid gap-6 sm:grid-cols-2">

            <section class="rounded-xl border border-gray-200 p-5">
                <h2 class="text-lg font-semibold">Entrega</h2>
                <p class="mt-2 text-gray-600">
                    {{ $compra->nome }}<br>
                    {{ $compra->rua }}, {{ $compra->numero }}@if ($compra->complemento), {{ $compra->complemento }}@endif<br>
                    {{ $compra->bairro }}<br>
                    {{ $compra->cidade }}/{{ $compra->estado }} · CEP {{ $compra->cep }}
                </p>
            </section>

            <section class="rounded-xl border border-gray-200 p-5">
                <h2 class="text-lg font-semibold">Pagamento</h2>
                <p class="mt-2 text-gray-600">{{ $compra->forma_pagamento }}</p>
            </section>

        </div>

        <a href="{{ route('vitrine') }}"
           class="mt-8 inline-block rounded-lg bg-indigo-600 px-6 py-3 font-medium text-white hover:bg-indigo-700">
            Continuar comprando
        </a>

    </div>
@endsection
