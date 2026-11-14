<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tela de Login - Onvit-e</title>
    <link rel="stylesheet" href="CSS/style.css">
    @vite('resources/css/login.css')
</head>
<body>
    <header>
       <h1><span style="color: #003366;">on</span>vit-e</h1>
    </header>
    <main>
        <section>
            <h2>Bem-Vindo ao onvit-e</h2>
            <p>Acesse sua conta para continuar</p>

            <span class="erro">
                @if(session('Sucesso'))
                    <p>{{ session('Sucesso') }}</p>
                @endif

                @if($errors->any())
                    <ul>
                        @foreach ($errors->all() as $erro)
                            <li>{{ $erro }}</li>
                        @endforeach
                    </ul>
                @endif
            </span>

            <form action="{{ route('login.entrar') }}" method="post">
                @csrf

                <label for="email">E-mail</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Digite seu e-mail"
                    value="{{ old('email') }}"
                    required
                >

                <label for="senha">Senha</label>
                <input
                    type="password"
                    id="senha"
                    name="senha"
                    placeholder="Digite sua senha"
                    required
                >

                <input
                    type="checkbox"
                    id="lembrar"
                    name="lembrar"
                >

                <label for="lembrar">Lembrar de mim</label>

                <a ref="#">Esqueci minha senha</a>
                <br><br>

                <a href="{{ route('cadastro') }}">Não tem conta ainda? Cadastre-se agora!!!</a>
                <br><br>

                <button type="submit">ENTRAR</button>
            </form>
        </section>
    </main>

    <footer class="rodape">
        <div class="rodape-inferior">
            <p>
            © 2026 onvi-e. Todos os direitos reservados.
            </p>
        </div>
    </footer>
</body>

</html>

