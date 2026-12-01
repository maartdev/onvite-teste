@extends('layouts.app')

@section('sem_categorias', true)



@section('conteudo')
    @session('pedido_id')
        <x-modal-pedido :pedido-id='$value' />
    @endsession

    @session('sucesso')
        <p class='bg-green-100 text-green-800 p-3 rounded'>{{ $value }}</p>
    @endsession

    @if ($errors->any())
    <div class='bg-red-100 text-red-800 p-3 rounded mx-20 mt-4'>
        <ul class='list-disc list-inside'>
            @foreach ($errors->all() as $erro)
                <li>{{ $erro }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form method='POST' action="{{ route('pedidos.criar') }}" enctype="multipart/form-data" class='grid grid-cols-2 gap-8 py-8 px-20'>
        @csrf

        {{-- Esquerda --}}
        <div class='border-r border-gray-300 pr-8'>
            <div class='flex items-center gap-2 mb-2'>
                <x-heroicon-o-light-bulb class='w-10 h-10 text-blue-700'/>
                <h2 class='text-2xl font-bold text-blue-950'>Dê vida à sua ideia!</h2>
            </div>

            <p class='text-gray-500'>Gostaria de um produto personalizado por você?</p>
            <p class='text-gray-500'>Nos diga o que pensa e trabalharemos juntos nisso!</p>

            <div class='space-y-6'>  
                <div>
                    <label for="titulo" class='block text-xl font-bold text-blue-950 mt-6'>Título da Ideia <span class='text-red-600'>*</span></label>
                    <input type="text" id='titulo' name='titulo_ideia' placeholder='EX.: Camiseta Oversized com estampa da NASA' maxlength="45" value="{{ old('titulo_ideia') }}"
                    class='w-full border border-gray-300 rounded p-2 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500'>
                    <p class='text-right text-sm text-gray-500'><span id='titulo_contador'>0</span>/45</p>
                </div>

                <div>
                    <label for="obs" class='block text-xl text-blue-950 font-bold'>Observações <span class='text-red-600'>*</span></label>
                    <textarea name="observacao" id="obs" placeholder='Conte mais sobre o estilo, cores, referências, qual o diferencial da sua ideia' rows=7 maxlength="250"
                    class='w-full border border-gray-300 rounded p-2 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 resize-none'>{{ old('observacao') }}</textarea>
                    <p class='text-right text-sm text-gray-500'><span id='obs_contador'>0</span>/250</p>
                </div>

                <div class='grid grid-cols-2 gap-4'>
                    <div class='flex items-center gap-3'>
                        <label for="estilo" class='w-16 text-xl font-bold text-blue-950'>Estilo</label>
                        <select name="estilo" id="estilo" class='w-36 bg-gray-200 border border-gray-300 rounded p-1'>
                            <option value="casual" selected>Casual</option>
                            <option value="esportivo">Esportivo</option>
                            <option value="social">Social</option>
                            <option value="alternativo">Alternativo</option>
                            <option value="streetwear">Streetwear</option>
                            <option value="minimalista">Minimalista</option>
                        </select>
                    </div>

                    <div class='flex items-center gap-3'>
                        <label for="gola" class='w-16 text-xl font-bold text-blue-950'>Gola</label>
                        <select name="gola" id="gola" class='w-36 bg-gray-200 border border-gray-300 rounded p-1'>
                            <option value="gola_redonda">Redonda</option>
                            <option value="gola_v" selected>V</option>
                            <option value="gola_alta">Alta</option>
                            <option value="gola_polo">Polo</option>
                        </select>
                    </div>

                    <div class='flex items-center gap-3'>
                        <label for="cor" class='w-16 text-xl font-bold text-blue-950'>Cor</label>
                        <select name="cor" id="cor" class='w-36 bg-gray-200 border border-gray-300 rounded p-1'>
                            <option value="preto">Preto</option>
                            <option value="branco" selected>Branco</option>
                            <option value="cinza">Cinza</option>
                            <option value="bege">Bege</option>
                            <option value="vermelho">Vermelho</option>
                            <option value="azul">Azul</option>
                            <option value="azul_marinho">Azul marinho</option>
                            <option value="verde">Verde</option>
                            <option value="amarelo">Amarelo</option>
                            <option value="rosa">Rosa</option>
                            <option value="roxo">Roxo</option>
                            <option value="marrom">Marrom</option>
                        </select>
                    </div>

                    <div class='flex items-center gap-3'>
                        <label for="manga" class='w-16 text-xl font-bold text-blue-950'>Manga</label>
                        <select name="manga" id="manga" class='w-36 bg-gray-200 border border-gray-300 rounded p-1'>
                            <option value="sem_manga" selected>Sem manga</option>
                            <option value="manga_curta">Manga curta</option>
                            <option value="manga_longa">Manga longa</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        {{-- Direita --}}
        <div class='space-y-6'>
            <div>
                <p class='text-xl font-bold text-blue-950'>Estampa</p>
                <label for="estampa" class='flex flex-col items-center justify-center w-full h-40 text-center text-sm text-gray-400 border border-gray-300 rounded cursor-pointer'>
                    <x-heroicon-o-cloud-arrow-up class='w-14 h-14 text-gray-400 mb-2'/>
                    <span id='estampa_texto'>Arraste uma imagem ou clique para enviar PNG, JPG (máx. 5MB)</span>
                </label>
                <button type='button' id='estampa_remove' class='hidden mt-2 text-sm text-red-600 hover:underline cursor-pointer'>Remover imagem</button>
                <input type="file" id='estampa' name='estampa' accept='image/png, image/jpeg' class='hidden'>
            </div>

            <div class='grid grid-cols-2 gap-4'>
                <div>
                    <label for="pos_estampa" class='block text-xl font-bold text-blue-950'>Posição da Estampa</label>
                    <select name="estampa_pos" id="pos_estampa" disabled class='w-full bg-gray-200 border border-gray-300 rounded p-2 invalid:italic invalid:text-gray-400 [&>option]:not-italic [&>option]:text-black disabled:opacity-50 disabled:cursor-not-allowed'>
                        <option value="">Selecione uma posição</option>
                        <option value="peito_central">Peito central</option>
                        <option value="peito_esquerdo">Peito esquerdo</option>
                        <option value="peito_direito">Peito direito</option>
                        <option value="frontal_completa">Frontal Completa</option>
                        <option value="costas_central">Costas central</option>
                        <option value="nuca">Nuca</option>
                        <option value="manga">Manga</option>
                    </select>
                </div>

                <div>
                    <label for="qntd" class='block text-xl font-bold text-blue-950'>Quantidade</label>
                    <input type="number" id='qntd' name='qntd' min='1' value='1' class='w-full border border-gray-300 rounded p-2 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500'>
                </div>
            </div>

            <div>
                <label for="texto" class='block text-xl font-bold text-blue-950'>Texto na peça (opcional)</label>
                <input type="text" name='texto' id='texto' placeholder='Ex.: Gastronomia, engenharia' maxlength="250" class='w-full border border-gray-300 rounded p-2 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500'>
                <p class='text-right text-sm text-gray-500'><span id='texto_contador'>0</span>/250</p>
            </div>

            <div class='flex items-center justify-between bg-blue-100 rounded-lg p-6'>
                <div>
                    <p class='text-gray-600'>Total do pedido</p>
                    <p id='total' class='text-3xl font-bold text-blue-700'>R$ 0,00</p>
                </div>

                <button type='submit' class='bg-blue-700 rounded text-white text-xl font-semibold px-10 py-4 hover:bg-blue-800 cursor-pointer'>Pagar Pedido</button>
            </div>
        </div>
    </form>

    <script>
        // ESTAMPA E POSIÇÃO ESTAMPA
        const input = document.getElementById('estampa');
        const texto = document.getElementById('estampa_texto');
        const posicao = document.getElementById('pos_estampa');
        const remover = document.getElementById('estampa_remove');
        const textoPadrao = 'Clique para enviar PNG, JPG (máx. 5MB)';

        // CÁLCULO DO TOTAL
        const qntd = document.getElementById('qntd');
        const textoPeca = document.getElementById('texto');
        const total = document.getElementById('total');

        const TAXA_FIXA = 40;
        const PRECO_BASE = 50;
        const ADICIONAL_ESTAMPA = 15;
        const ADICIONAL_TEXTO = 5;
        const PISO_UNITARIO = 40;

        // FUNÇÃO PARA CALCULAR O PREÇO
        function calcularTotal() {
            const quantidade = Number(qntd.value);
            const temEstampa = input.files[0] !== undefined;
            const temTexto = textoPeca.value.trim() !== ''; // trim = remove espaços em branco

            if (!quantidade || quantidade < 1) {
                total.textContent = 'R$ 0,00';
                return;
            }

            let valorUnit = PRECO_BASE;

            if (temEstampa) {
                valorUnit += ADICIONAL_ESTAMPA;
            }

            if (temTexto) {
                valorUnit += ADICIONAL_TEXTO;
            }

            let desconto = 0;
            if (quantidade >= 100) {
                desconto = 0.15;
            } else if (quantidade >= 30) {
                desconto = 0.10;
            } else if (quantidade >= 10) {
                desconto = 0.05;
            }

            valorUnit = valorUnit * (1 - desconto);
            valorUnit = Math.max(valorUnit, PISO_UNITARIO);

            const valorTotal = TAXA_FIXA + quantidade * valorUnit;

            total.textContent = 'R$ ' + valorTotal.toFixed(2).replace('.', ',');
        }

        qntd.addEventListener('input', calcularTotal);
        textoPeca.addEventListener('input', calcularTotal);

        calcularTotal();

        // FUNÇÃO PARA ATUALIZAR A INTERFACE APÓS A INSERÇÃO DE UMA ESTAMPA
        function atualizar() {
            const arquivo = input.files[0]; // arquivo (True) | undefined (False)

            if (arquivo) {
                texto.textContent = arquivo.name;
                posicao.disabled = false;
                posicao.required = true;
                remover.classList.remove('hidden');
            } else {
                texto.textContent = textoPadrao;
                posicao.disabled = true;
                posicao.required = false;
                posicao.value = '';
                remover.classList.add('hidden');
            }

            calcularTotal();
        }

        input.addEventListener('change', atualizar); // chama a função quando o evento ocorrer

        remover.addEventListener('click', function () {
            input.value = '';
            atualizar();
        });

        // CONTADOR DE CARACTERES
        function ligarContador(idCampo, idContador) {
            const campo = document.getElementById(idCampo);
            const contador = document.getElementById(idContador);

            function atualizarContador() {
                contador.textContent = campo.value.length;
            }

            campo.addEventListener('input', atualizarContador);
            atualizarContador();
        }

        ligarContador('titulo', 'titulo_contador');
        ligarContador('obs', 'obs_contador');
        ligarContador('texto', 'texto_contador');
    </script>
@endsection