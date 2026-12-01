<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <header>
        <h2>Insira seus dados:</h2>
    </header>
    <main>
        <section>
            <form method="POST" action="/cadastro">
                <label for="nome">Nome</label>
                <input type="text" name="nome" id="nome">

                <label for="email">Email</label>
                <input type="text" name="email" id="email">

                <label for="senha">Senha</label>
                <input type="password" name="senha" id="senha">

                <button type="submit">Cadastrar</button>
            </form>
        </section>
    </main>
</body>
</html>
<?php /**PATH C:\Users\Lenovo\onvite-teste-main\resources\views/cadastro_teste.blade.php ENDPATH**/ ?>