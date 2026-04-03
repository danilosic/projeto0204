<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projeto 0204</title>
</head>
<body>
    <h2>Atualização parcial dos dados</h2>
    <form method="POST" action="resultado.php">
        <label for="id">Id da postagem</label>
        <input type="text" name="id" required><br><br>
        <label for="title">Título da postagem</label>
        <input type="text" name="title"><br><br>
        <label for="body">Corpo da postagem</label>
        <input type="text" name="body"><br><br>
        <label for="userId">Id do usuário</label>
        <input type="text" name="userId"><br><br>
        <button type="submit">Atualizar</button>
    </form>
</body>
</html>