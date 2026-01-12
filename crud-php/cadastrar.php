<?php 

require 'conexao.php';

$dados = [
    'nome' => $_POST['nome'],
    'email' => $_POST['email'],
    'senha' => $_POST['senha']
];

try {
    chamarAPI('POST', '/usuario/cadastrar', $dados);
    header("Location: index.php");
} catch(Exception $e) {
    echo "Erro ao cadastrar usuário: " . $e->getMessage();
}

?>
