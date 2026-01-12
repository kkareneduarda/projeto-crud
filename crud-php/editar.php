<?php

require 'conexao.php';

$id = $_GET['id'];
$result = chamarAPI('GET', '/usuario/' . $id);

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Usuários</title>
</head>
<body>
    <h1>Atualizar Usuário</h1>
    <form action="atualizar.php?id=<?=$result['id']?>" method="post">
        <label for="nome">Nome:</label>
        <input value="<?=$result['nome']?>" class="form-control" type="text" name="nome">
        <br><br>
        <label for="email">Email:</label>
        <input value="<?=$result['email']?>" class="form-control" type="text" name="email">
        <br><br>
        <label for="senha">Senha:</label>
        <input value="<?=$result['senha']?>" class="form-control" type="text" name="senha">
        <br><br>
        <button type="submit">Atualizar</button>
    </form>
</body>
</html>