<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Recupera Senha</title>
</head>
<body>
    <h1>Recuperação de Senha</h1>
    <form action="{{ route('recupera-senha') }}" method="POST">
        @csrf
        <label for="email">email</label>
        <input type="email" id="email" name="email" required>
        <br>

        <label for="senha">Senha:</label>
        <input type="password" id="senha" name="senha" required>
        <br>
        <button type="submit">Recuperar Senha</button>
    </form>
    <p>Se você esqueceu sua senha, insira seu email e enviaremos um link para redefini-la.</p>

</body>
</html>
