<?php
// Inclui o arquivo de conexão
require_once 'src/Conexao.php';

// Cria a instância da conexão
$conexao = new Conexao();
$conecta = $conexao->getMysqli();

// Verifica se a conexão deu certo
if (!$conecta) {
    die("Erro na conexão: " . mysqli_connect_error());
}

// Verifica se o formulário foi enviado
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nome = trim($_POST['nome']);
    $senha = trim($_POST['senha']);
    $email = trim($_POST['email']);
    $lembretes = isset($_POST['lembretes']) ? 1 : 0;

    // Validação: campos obrigatórios
    if (empty($nome) || empty($senha) || empty($email)) {
        echo "<p style='color:red; text-align:center;'>Todos os campos obrigatórios devem ser preenchidos!</p>";
    } else {
        // Protege contra SQL Injection
        $nome = mysqli_real_escape_string($conecta, $nome);
        $senha = mysqli_real_escape_string($conecta, $senha);
        $email = mysqli_real_escape_string($conecta, $email);

        // Insere os dados no banco
        $sql = "INSERT INTO cadastro (nome, senha, email, sit) 
                VALUES ('$nome', '$senha', '$email', 1)";
        $result = $conecta->query($sql);

        if ($result) {
            // Redireciona para index.php
            header("Location: index.php");
            exit();
        } else {
            echo "<p style='color:red; text-align:center;'>Erro: " . mysqli_error($conecta) . "</p>";
        }
    }
}

// Contagem de registros
$sqlCount = mysqli_query($conecta, "SELECT * FROM cadastro");
$totalRegistros = mysqli_num_rows($sqlCount);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro</title>
    <link rel="stylesheet" href="cadastro.css">
</head>
<body>
    <a href="index.php" class="btn-home" title="Página Inicial">🏠</a>
<main>
    <section class="container">
        <h1>Cadastro de Usuário</h1>
        <form action="#" method="POST">
            <div class="form-group">
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" required>
            </div>
            <div class="form-group">
                <label for="senha">Senha:</label>
                <input type="text" id="senha" name="senha" required>
            </div>
            <div class="form-group">
                <label for="email">E-mail:</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="checkbox-group">
                <input type="checkbox" id="lembretes" name="lembretes">
                <label for="lembretes">Receber e-mail de lembretes</label>
            </div>
            
            <button type="submit">Próximo</button>
        </form>
        <p>Total de registros: <?php echo $totalRegistros; ?></p>
    </section>
</main>
</body>
</html>
