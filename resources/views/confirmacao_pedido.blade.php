@extends('layouts.app')

@section('sem_categorias', true)

@section('conteudo')

    @vite('resources/css/confirmacao_pedido.css')
    <main>

        <section class="cartao-confirmacao">

            <h1>Pedido Confirmado!</h1>

            <div class="icone-confirmacao" aria-label="Pedido confirmado">
                <span>&#10004;</span>
            </div>

            <p>
                Seu pedido nº {{ $compra->id }} chegará em breve!
            </p>

            <button
                type="button"
                onclick="window.location.href='{{ route('personalizacao') }}'"
            >
                &#128161; Envie uma Ideia!
            </button>

            <p>
                Tem alguma sugestão? Conte para gente!<br>
                Sua ideia pode virar um produto em nossa Loja!
            </p>

        </section>

    </main>
@endsection
