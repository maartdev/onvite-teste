@extends('layouts.app')

@section('conteudo')

    <form action="{{ route('projetos') }}">
        <div class='flex'>
            <aside class='w-64 p-4'>
                
                <div class='flex items-center justify-between pb-4'>
                    <div class='flex items-center gap-2'>
                        <x-heroicon-o-adjustments-horizontal class='size-5 text-blue-700'/>
                        <span class='text-sm font-semibold text-blue-700'>Filtros</span>
                    </div>
                    <a href="{{ route('projetos') }}" class='text-sm font-semibold text-blue-700 hover:underline'>Limpar tudo</a>
                </div>

                <div class='space-y-2 border-b border-gray-300 py-3'>
                    <p class='text-sm font-bold text-blue-950'>Status</p>
                    <label class='flex items-center gap-2 text-sm'>
                        <input type="checkbox" name='status[]' value='andamento' @checked(in_array('andamento', $status)) class='size-4 accent-blue-700'>
                        Em andamento
                    </label>
                    <label class='flex items-center gap-2 text-sm'>
                        <input type="checkbox" name='status[]' value='aprovada' @checked(in_array('aprovada', $status)) class='size-4 accent-blue-700'>
                        Aprovada
                    </label>
                </div>

                <div class='space-y-2 py-3 border-b border-gray-300'>
                    <p class='text-sm font-bold text-blue-950'>Porcentagem da meta</p>
                    <label class='flex items-center gap-2 text-sm'>
                        <input type="checkbox" name='meta[]' value='0-25' @checked(in_array('0-25', $meta)) class='size-4 accent-blue-700'>
                        Menos de 25%
                    </label>

                    <label class='flex items-center gap-2 text-sm'>
                        <input type="checkbox" name='meta[]' value='25-50' @checked(in_array('25-50', $meta)) class='size-4 accent-blue-700'>
                        25% a 50%
                    </label>

                    <label class='flex items-center gap-2 text-sm'>
                        <input type="checkbox" name='meta[]' value='50-75' @checked(in_array('50-75', $meta)) class='size-4 accent-blue-700'>
                        50% a 75%
                    </label>

                    <label class='flex items-center gap-2 text-sm'>
                        <input type="checkbox" name='meta[]' value='75-100' @checked(in_array('75-100', $meta)) class='size-4 accent-blue-700'>
                        75% a 100%
                    </label>

                    <label class='flex items-center gap-2 text-sm'>
                        <input type="checkbox" name='meta[]' value='100+' @checked(in_array('100+', $meta)) class='size-4 accent-blue-700'>
                        Mais que 100%
                    </label>
                </div>

                <button type="submit" class="w-full bg-blue-700 text-white text-sm font-semibold rounded py-2 mt-4 hover:bg-blue-800 cursor-pointer">
                    Aplicar filtros
                </button>
            </aside>
        
            <section class='flex-1 p-6'>
                <div class='flex justify-between'>
                    <div>
                        <h1 class='text-2xl font-bold text-blue-950'>
                            Apoie estes <span class='text-blue-700'>projetos</span>!
                        </h1>
                        <p class='text-xs text-gray-500'>{{ count($projetos) }} projetos</p>
                    </div>

                    <div class='flex items-center gap-2'>
                        <label for="ordenar" class='text-xs'>Ordenar por:</label>
                        <select name="ordenar" id="ordenar" onchange="this.form.submit()" class='border border-gray-300 rounded-full text-xs px-3 py-2'>
                            <option value="relevantes" @selected($ordenar === 'relevantes')>Mais relevantes</option>
                            <option value="recentes" @selected($ordenar === 'recentes')>Mais recentes</option>
                            <option value="antigos" @selected($ordenar === 'antigos')>Mais antigos</option>
                        </select>
                    </div>
                </div>

                <div class='grid grid-cols-4 gap-6 mt-6'>
                    @foreach ($projetos as $projeto)
                        <x-card-projeto
                            :titulo="$projeto->pedido->titulo_ideia"
                            :autor="$projeto->pedido->cliente->nome"
                            :dias="$projeto->diasRestantes()"
                            :percentual="$projeto->percentualMeta()"
                            :curtidas="$projeto->curtidas_count"
                            :imagem="$projeto->pedido->estampa_img"
                        />
                    @endforeach
                </div>
            </section>
        </div>
    </form>
@endsection