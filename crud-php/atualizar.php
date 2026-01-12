<?php

require 'conexao.php';

$id = $_GET['id'];
$dados = [
    'nome' => $_POST['nome'],
    'email' => $_POST['email'],
    'senha' => $_POST['senha']
];

try {
    chamarAPI('PUT', '/usuario/atualizar/' . $id, $dados);
    header("Location: index.php");
} catch(Exception $e) {
    echo "Erro ao atualizar usuário: " . $e->getMessage();
}

?>