<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página Inicial - Noteday</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="logo">Noteday</div>
        <nav>
            <a href="sobre.php">Sobre</a>

            <?php if (isset($_SESSION['user_role'])): ?>
                <a href="perfil.php">
                    Meu Perfil
                    <?php if (!empty($_SESSION['user_name'])): ?>
                        (<?php echo htmlspecialchars($_SESSION['user_name']); ?>)
                    <?php endif; ?>
                </a>

                <?php if ($_SESSION['user_role'] === 'admin'): ?>
                    <a href="admin.php">Painel Admin</a>
                <?php endif; ?>

                <a href="logout.php">Sair</a>

            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="cadastro.php">Cadastro</a>
            <?php endif; ?>

            <a href="eventos.php">Eventos</a>
        </nav>
    </header>

    <main>
        <section id="user-area">
            <h1>Bem-vindo à Página Inicial!</h1>
            <p>Explore nossos conteúdos e serviços!</p>
            <button class="cta-button" onclick="window.location.href='login.php'">Explore Já!</button>

            <br><br>
            <!-- Botão visível para todos -->
            <button class="admin-button" onclick="window.location.href='admin.php'">
                Área Administrativa
            </button>
        </section>

        <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
            <section id="admin-panel">
                <hr>
                <h2>Painel do Administrador</h2>
                <p>Aqui você pode gerenciar o conteúdo e os usuários do seu site : .</p>
                <ul>
                    <li><a href="usuarios.php">Gerenciar Usuários</a></li>
                </ul>
            </section>
        <?php endif; ?>
    </main>

    <footer>
        <p>&copy; 2025 Noteday. Todos os direitos reservados.</p>
    </footer>
</body>
</html>
