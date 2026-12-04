@extends('layouts.app')

@section('titulo', 'Pedido Confirmado')
@section('sem_categorias', true)

@section('pagina_css')
    @vite('resources/css/confirmacao_pedido.css')
@endsection

@section('conteudo')
    <main class="pagina-confirmacao">

        <section class="cartao-confirmacao">

            <h1>Pedido Confirmado!</h1>

            <div class="icone-confirmacao" aria-label="Pedido confirmado">
                <span>&#10004;</span>
            </div>

            <p class="mensagem-confirmacao">
                Seu pedido nº {{ $compra->id }} chegará em breve!
            </p>

            <a href="{{ route('personalizacao') }}" class="btn-confirmar">
                &#128161; Envie uma Ideia!
            </a>

            <a href="{{ route('vitrine') }}" class="btn-confirmar">
                Continuar comprando!
            </a>

            <p class="analise">
                Tem alguma sugestão? Conte para gente!<br>
                Sua ideia pode virar um produto em nossa Loja!
            </p>

        </section>

    </main>
@endsection
