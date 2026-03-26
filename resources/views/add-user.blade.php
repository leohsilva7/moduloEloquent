{{-- AULA 04.11 --}}
    <!doctype html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Criar Usuário</title>
</head>
<body>
<form action="{{route('user.store')}}" method="post">
    @csrf
    <div>
        <label for="name-id">Nome</label>
        <input type="text" name="name" id="name-id">
    </div>
    <div>
        <label for="email-id">Email: </label>
        <input type="email" name="email" id="email-id">
    </div>
    <div>
        <label for="password-id">Senha: </label>
        <input type="password" name="password" id="password-id">
    </div>
    <button type="submit">Criar</button>
</form>
</body>
</html>
