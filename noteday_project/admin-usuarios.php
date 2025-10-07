<?php
require_once "src/Conexao.php";

$sql = "SELECT * FROM cadastro";
$bd = new Conexao();
$conecta = $bd->getMysqli();
$usuarios = $conecta->query($sql)->fetch_all();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="adm_usuario.css">
    <title>Lista de Usuários</title>

</head>

<body>
    <h1>Usuários Cadastrados</h1>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>E-mail</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($usuarios as $u): ?>
                    <tr>
                        <td data-label="ID"><?= $u[0] ?></td>
                        <td data-label="Nome"><?= htmlspecialchars($u[3]) ?></td>
                        <td data-label="E-mail"><?= htmlspecialchars($u[1]) ?></td>
                        <td data-label="Status">
                            <?php
                            $status = strtolower($u[4]);
                            $classe = $status === 'ativo' ? 'ativo' : 'inativo';
                            ?>
                            <span class="status <?= $classe ?>"><?= ucfirst($status) ?></span>
                        </td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>
</body>
</html>
