<?php
require_once 'src/Conexao.php';

$conexao = new Conexao();
$conecta = $conexao->getMysqli();

if (!$conecta) {
    die("Erro na conexão: " . mysqli_connect_error());
}

// CADASTRAR
if (isset($_POST['add_evento'])) {
    $tarefa = mysqli_real_escape_string($conecta, $_POST['tarefa']);
    $data = mysqli_real_escape_string($conecta, $_POST['data']);

    $sql = "INSERT INTO eventos (tarefa, data, idusuario) VALUES ('$tarefa', '$data', 1)";
    $conecta->query($sql);

    echo "<meta http-equiv='refresh' content='0; eventos.php'>";
}

// EXCLUIR
if (isset($_POST['delete_evento'])) {
    $id = intval($_POST['delete_evento']);
    $sql = "DELETE FROM eventos WHERE ideventos = $id";
    $conecta->query($sql);
    echo "<meta http-equiv='refresh' content='0; eventos.php'>";
}

// EDITAR
$evento_edit = null;
if (isset($_GET['edit'])) {
    $id_edit = intval($_GET['edit']);
    $sql = "SELECT * FROM eventos WHERE ideventos = $id_edit";
    $res = $conecta->query($sql);
    if ($res->num_rows > 0) {
        $evento_edit = $res->fetch_assoc();
    }
}

// SALVAR EDIÇÃO
if (isset($_POST['update_evento'])) {
    $id = intval($_POST['id']);
    $tarefa = mysqli_real_escape_string($conecta, $_POST['tarefa']);
    $data = mysqli_real_escape_string($conecta, $_POST['data']);

    $sql = "UPDATE eventos SET tarefa='$tarefa', data='$data' WHERE ideventos=$id";
    $conecta->query($sql);

    echo "<meta http-equiv='refresh' content='0; eventos.php'>";
}

// Buscar todos eventos do usuário
$sql = "SELECT * FROM eventos WHERE idusuario = 1";
$eventos = $conecta->query($sql)->fetch_all();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="eventos.css">
    <title>Registro de Eventos</title>
</head>
<body>
    <a href="index.php" class="btn-home" title="Página Inicial">🏠</a>
    <!-- Formulário de cadastro / edição -->
    <form action="" method="post" class="container">
        <h1>Registro de Eventos</h1>

        <?php if ($evento_edit): ?>
            <h2>Editando Evento #<?= $evento_edit['ideventos'] ?></h2>
            <input type="hidden" name="id" value="<?= $evento_edit['ideventos'] ?>">
        <?php else: ?>
            <h2>Novo Evento</h2>
        <?php endif; ?>

        <div class="form-group">
            <label for="dataEvento">Data:</label>
            <input type="date" id="dataEvento" name="data" required 
                value="<?= $evento_edit ? $evento_edit['data'] : '' ?>">
        </div>
        <div class="form-group">
            <label for="descricaoEvento">Descrição:</label>
            <textarea id="descricaoEvento" rows="3" placeholder="Ex: Reunião, Aniversário..." name="tarefa" required><?= $evento_edit ? htmlspecialchars($evento_edit['tarefa']) : '' ?></textarea>
        </div>

        <?php if ($evento_edit): ?>
            <input type="submit" name="update_evento" value="Salvar Alterações">
            <a href="eventos.php" class="btn btn-secondary">Cancelar</a>
        <?php else: ?>
            <input type="submit" id="btnAdd" name="add_evento" value="Adicionar Evento">
        <?php endif; ?>
    </form>

    <!-- Lista de eventos -->
    <div id="listaEvento">
        <h2>Eventos Agendados</h2>

        <?php if (count($eventos) == 0): ?>
            <p id="mensagemSemEvento">Nenhum evento agendado ainda.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>DATA</th>
                        <th>TAREFA</th>
                        <th>AÇÕES</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($eventos as $e): ?>
                        <tr>
                            <td><?= $e[0] ?></td>
                            <td><?= date("d/m/Y", strtotime($e[1])) ?></td>
                            <td><?= htmlspecialchars($e[2]) ?></td>
                            <td class="acao-buttons">
                                <a href="eventos.php?edit=<?= $e[0] ?>" class="btn btn-success">✏️ Editar</a>
                                <form action="" method="post" style="display:inline;">
                                    <button type="submit" name="delete_evento" value="<?= $e[0] ?>" class="btn btn-danger">🗑 Excluir</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        <?php endif ?>
    </div>
</body>
</html>
