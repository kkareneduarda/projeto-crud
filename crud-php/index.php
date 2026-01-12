<?php

require 'conexao.php';

$result = chamarAPI('GET', '/usuario/listar');


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Usuários</title>
</head>
<body>
    <h1>Cadastrar de Usuários</h1>
    <form action="cadastrar.php" method="post">
        <label for="nome">Nome:</label>
        <input  class="form-control" type="text" name="nome">
        <br><br>
        <label for="email">Email:</label>
        <input  class="form-control" type="text" name="email">
        <br><br>
        <label for="senha">Senha:</label>
        <input  class="form-control" type="text" name="senha">
        <br><br>
        <button type="submit">Cadastrar</button>
    </form>
    <table class="table table-striped">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Opções</th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($result as $row): ?>
                    <tr>
                        <td><?= $row['nome'] ?></td>
                        <td class="d-flex justify-content-end gap-3">
                            <a class="btn btn-sm btn-primary" href="visualizar.php?id=<?= $row['id'] ?>">Ver</a>
                            <a class="btn btn-sm btn-warning" href="editar.php?id=<?= $row['id'] ?>">Editar</a>
                            <a class="btn btn-sm btn-danger" href="deletar.php?id=<?= $row['id'] ?>">Excluir</a>
                        </td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
</body>
</html>