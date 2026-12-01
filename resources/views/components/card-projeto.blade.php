@props(['titulo', 'autor', 'dias', 'percentual', 'curtidas', 'imagem' => null])

<div class='border border-gray-300 rounded-lg overflow-hidden'>
    <img src="{{ $imagem ? asset('storage/' . $imagem) : asset('img/produtos/camiseta.png') }}" alt="{{ $titulo }}" class='w-full h-40 object-cover'>

    <div class='h-1.5 bg-gray-300'>
        <div class='h-1.5 bg-blue-600' style="width: {{ min($percentual, 100) }}%"></div>
    </div>

    <div class='p-3 space-y-2'>
        <div class='flex justify-between text-sm text-gray-500'>
            <span class='whitespace-nowrap'>{{ $dias == 1 ? 'Falta 1 dia' : "Faltam $dias dias" }}</span>
            <span class='italic'>{{ number_format($percentual, 2, ',', '.') }}%</span>
        </div>

        <h3 class='font-bold truncate'>{{ $titulo }}</h3>

        <div class='flex items-center gap-2 text-sm'>
            <img src="{{ asset('img/barra/avatar.png') }}" alt="Avatar" class='size-6 rounded-full object-cover'>
            <span>{{ $autor }}</span>
        </div>

        <div class='flex items-center justify-end gap-2'>
            <span>{{ $curtidas }}</span>
            <x-heroicon-s-heart class='size-6 text-rose-600'/>
        </div>
    </div>
</div>