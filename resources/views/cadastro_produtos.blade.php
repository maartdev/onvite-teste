<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Adicionar Produto - Onvit-e</title>

    @vite('resources/css/cadastro_produtos.css')
</head>

<body>

    <div class="admin-container">

        <aside class="sidebar">

            <div class="logo">
                <h1>onvit-e</h1>
            </div>

            <nav class="menu">
                <a href="#" class="menu-item">
                    <span>⌂</span> Início
                </a>

                <a href="#" class="menu-item ativo">
                    <span>▣</span> Produtos
                </a>

                <a href="#" class="menu-item">
                    <span>◈</span> Aprovações
                </a>

                <a href="#" class="menu-item">
                    <span>♧</span> Relatórios
                </a>
            </nav>

            <a href="#" class="ajuda">
                ⓘ Central de ajuda
            </a>

        </aside>

        <main class="conteudo">

            <header class="topbar">

                <div class="usuario">
                    <div class="usuario-logo">
                        <strong>NANA<br>BOROK</strong>
                    </div>

                    <div class="usuario-info">
                        <strong>NANABOROK</strong>
                        <span>Minha conta</span>
                    </div>

                    <span class="seta">⌄</span>
                </div>

            </header>

            <section class="pagina-produto">

                <div class="titulo-pagina">
                    <span class="mais">+</span>
                    <h2>Adicionar novo produto</h2>
                </div>

                <h3>Informações do produto</h3>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $erro)
                                <li>{{ $erro }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('sucesso'))
                    <div class="alert alert-success">
                        {{ session('sucesso') }}
                    </div>
                @endif

                <form
                    action="{{ route('produtos.cadastrar') }}"
                    method="POST"
                    enctype="multipart/form-data"
                >

                    @csrf

                    <div class="form-grid">

                        <!-- IMAGENS -->
                        <div class="campo imagens">

                            <label>Imagens do Produto</label>

                            <label for="imagens" class="upload-area">

                                <span class="upload-icone">⇧</span>

                                <span>
                                    Selecione até 5 imagens
                                    PNG, JPG ou WEBP (máx. 5MB cada)
                                </span>

                            </label>

                            <input
                                type="file"
                                name="imagens[]"
                                id="imagens"
                                accept="image/png,image/jpeg,image/webp"
                                multiple
                            >

                            @error('imagens')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror

                            @error('imagens.*')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror

                        </div>

                        <!-- NOME -->
                        <div class="campo">

                            <label for="nome_produto">Nome do Produto</label>

                            <input
                                type="text"
                                name="nome_produto"
                                id="nome_produto"
                                value="{{ old('nome_produto') }}"
                                maxlength="45"
                                required
                            >

                        </div>

                        <!-- DESCRIÇÃO -->
                        <div class="campo descricao">

                            <label for="desc_produto">Descrição do Produto</label>

                            <textarea
                                name="desc_produto"
                                id="desc_produto"
                                rows="4"
                                required
                            >{{ old('desc_produto') }}</textarea>

                        </div>

                        <!-- PREÇO -->
                        <div class="campo">

                            <label for="preco">Preço</label>

                            <input
                                type="number"
                                name="preco"
                                id="preco"
                                value="{{ old('preco') }}"
                                step="0.01"
                                min="0"
                                required
                            >

                        </div>

                        <!-- ESTOQUE -->
                        <div class="campo">

                            <label for="estoque">Estoque</label>

                            <input
                                type="number"
                                name="estoque"
                                id="estoque"
                                value="{{ old('estoque') }}"
                                min="0"
                                required
                            >

                        </div>

                        <!-- TAMANHO -->
                        <div class="campo">

                            <label for="tamanho">Tamanho</label>

                            <select name="tamanho" id="tamanho" required>

                                <option value="">Selecione</option>

                                @foreach (['PP', 'P', 'M', 'G', 'GG', 'XG'] as $tamanho)
                                    <option
                                        value="{{ $tamanho }}"
                                        {{ old('tamanho') == $tamanho ? 'selected' : '' }}
                                    >
                                        {{ $tamanho }}
                                    </option>
                                @endforeach

                            </select>

                        </div>

                        <!-- COR -->
                        <div class="campo">

                            <label for="cor">Cor</label>

                            <input
                                type="text"
                                name="cor"
                                id="cor"
                                value="{{ old('cor') }}"
                                required
                            >

                        </div>

                    </div>

                    <!-- BOTÕES -->
                    <div class="botoes">

                        <a href="{{ url()->previous() }}" class="btn cancelar">
                            <span>×</span> Cancelar
                        </a>

                        <button type="submit" class="btn publicar">
                            <span>➤</span> Publicar produto
                        </button>

                    </div>

                </form>

            </section>

        </main>

    </div>

</body>
</html>
