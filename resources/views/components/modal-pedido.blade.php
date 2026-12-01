@props(['pedidoId']) {{-- Declara quais dados o componente recebe de fora. Dentro dele pedidoId passa a existir. --}}

<div id='modal_pedido' class='fixed inset-0 z-50 flex items-center justify-center bg-black/50'>
    <div class='relative w-full max-w-md rounded-lg bg-white p-8 text-center'>
        <form method="POST" action="{{ route('sugestoes.criar-do-pedido') }}" class='space-y-4'>
            @csrf
            <input type="hidden" name='pedido_id' value='{{ $pedidoId }}'>

            <button type='button' id='close_modal' class='absolute top-3 right-3 cursor-pointer'>
                <x-heroicon-o-x-mark class='w-6 h-6 text-gray-500' />
            </button>

            <div class='flex flex-col items-center gap-4'>
                <h2 class='text-2xl font-bold text-blue-700'>Pedido Confirmado!</h2>
                <x-heroicon-o-check-circle class='w-29 g-20 text-blue-700'/>
                <p class='text-gray-500'>Seu produto chegará em breve!</p>
            </div>

            <div class='flex flex-col items-center gap-1'>
                <label class="flex items-center gap-2 text-xl">
                    <input type="checkbox" id='checkbox' name='disponivel' value='1' class='w-5 h-5'>
                    Disponibilizar ideia na aba de Projetos
                </label>
                <span class='font-semibold text-amber-400'>+750 NanaCash</span>
            </div>

            <p id='aviso_analise' class='text-gray-500 text-sm'>Sua ideia passará por uma análise</p>

            <button type="submit" class='bg-blue-700 rounded text-white text-xl font-semibold px-13 py-1 hover:bg-blue-800 cursor-pointer'>Ok</button>

        </form>
    </div>
</div>

<script>
    const modal = document.getElementById('modal_pedido');
    const close = document.getElementById('close_modal');
    const checkbox = document.getElementById('checkbox');
    const aviso = document.getElementById('aviso_analise');

    // Mostrar o aviso ao marcar a CheckBox
    function atualizarAviso()
    {
        aviso.classList.toggle('hidden', !checkbox.checked);
    }
    checkbox.addEventListener('change', atualizarAviso)

    atualizarAviso();

    // Fechar o Modal
    close.addEventListener('click', function(){
        modal.remove();
    })
</script>