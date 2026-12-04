@props(['titulo', 'autor', 'dias', 'percentual', 'curtidas', 'imagem' => null, 'id', 'curtido' => false])

<div class='border border-gray-300 rounded-lg overflow-hidden bg-white'>
    <a href="{{ route('projetos.show', $id) }}" class='block'>
        <img src="{{ $imagem ? asset('storage/' . $imagem) : asset('img/produtos/camiseta.png') }}" alt="{{ $titulo }}" class='w-full h-40 object-cover'>
    </a>

    <div class='h-1.5 bg-gray-300'>
        <div class='h-1.5 bg-blue-600' style="width: {{ min($percentual, 100) }}%"></div>
    </div>

    <div class='p-3 space-y-2'>
        <div class='flex justify-between text-sm text-gray-500'>
            <span class='whitespace-nowrap'>{{ $dias == 1 ? 'Falta 1 dia' : "Faltam $dias dias" }}</span>
            <span class='italic'>{{ number_format($percentual, 2, ',', '.') }}%</span>
        </div>

        <h3 class='font-bold truncate'>
            <a href="{{ route('projetos.show', $id) }}" class='hover:text-blue-700 hover:underline'>
                {{ $titulo }}
            </a>
        </h3>

        <div class='flex items-center gap-2 text-sm'>
            <img src="{{ asset('img/barra/avatar.png') }}" alt="Avatar" class='size-6 rounded-full object-cover'>
            <span>{{ $autor }}</span>
        </div>

        <form method="POST" action="{{ route('sugestoes.curtir', $id) }}" class='flex items-center justify-end gap-2'>
            @csrf
            <span class="{{ $curtido ? 'text-rose-600' : '' }}">{{ $curtidas }}</span>
            <button type="submit" class="cursor-pointer">
                @if ($curtido)
                    <x-heroicon-s-heart class='size-6 text-rose-600'/>
                @else
                    <x-heroicon-o-heart class='size-6'/>
                @endif
            </button>
        </form>
    </div>
</div>