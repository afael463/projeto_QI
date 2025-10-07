<?php
session_start();
require_once 'src/Conexao.php';

$conexao = new Conexao();
$conecta = $conexao->getMysqli();

if (!$conecta) {
    die("Erro na conexão: " . mysqli_connect_error());
}

// Verifica se o formulário foi enviado
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = mysqli_real_escape_string($conecta, $_POST['email']);
    $senha = mysqli_real_escape_string($conecta, $_POST['senha']);

    // Consulta no banco
    $sql = "SELECT * FROM cadastro WHERE email='$email' AND senha='$senha' AND sit=1";
    $result = $conecta->query($sql);

    if ($result->num_rows > 0) {
        // Usuário encontrado, inicia sessão
        $usuario = $result->fetch_assoc();
        $_SESSION['idusuario'] = $usuario['id']; // ou 'idusuario', conforme seu campo
        $_SESSION['nome'] = $usuario['nome'];

        // Redireciona para eventos
        header("Location: eventos.php");
        exit();
    } else {
        // Usuário ou senha incorretos
        echo "<p style='color:red; text-align:center;'>E-mail ou senha incorretos!</p>";
        echo "<p style='text-align:center;'><a href='login.php'>Voltar ao login</a></p>";
    }
} else {
    header("Location: login.php");
    exit();
}
?>
