<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Noteday</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>
    <a href="index.php" class="btn-home" title="Página Inicial">🏠</a>
    <div class="login-container">
        <h1>Login</h1>
        <form action="verifica_login.php" method="post">
            <div class="login-group">
                <label for="email">E-mail:</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="login-group">
                <label for="senha">Senha:</label>
                <input type="password" id="senha" name="senha" required>
            </div>

         <button type="submit" class="btn btn-secondary">Entrar</button>
        </form>

        <div class="link">
            <p>Não tem uma conta? <a href="cadastro.php">Cadastre-se</a></p>
        </div>
    </div>
</body>
</html>
