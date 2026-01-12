<?php

require 'conexao.php';

$id = $_GET['id'];
$result = chamarAPI('GET', '/usuario/' . $id);

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vizualizando Usuário</title>
</head>
<body>
    <h1>Visualizando Usuário</h1>
    <p>ID: <?= $result['id'] ?></p>
    <p>Nome: <?= $result['nome'] ?></p>
    <p>Email: <?= $result['email'] ?></p>
    <p>Senha: <?= $result['senha'] ?></p>
    <a href="index.php">Voltar</a>
</body>
</html>