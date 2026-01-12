<?php

require 'conexao.php';

$id = $_GET['id'];

try{
    chamarAPI('DELETE', '/usuario/deletar/' . $id);
    header("Location: index.php");
}catch(Exception $e){
    echo "Erro ao deletar usuário: " . $mysqli->error;
}