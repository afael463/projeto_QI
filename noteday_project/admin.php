<?php
session_start();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel do Administrador - Noteday</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* =========================
   ESTILO - PÁGINA ADMIN
   ========================= */
.admin-container {
    background: #fff;
    max-width: 800px;
    margin: 60px auto;
    padding: 40px 30px;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    text-align: center;
    animation: fadeIn 0.5s ease;
}

.admin-container h1 {
    color: #0a3d62;
    font-size: 28px;
    margin-bottom: 15px;
}

.admin-container p {
    color: #555;
    margin-bottom: 30px;
    font-size: 16px;
}

.admin-actions {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.admin-btn {
    display: inline-block;
    background: linear-gradient(135deg, #3c6382, #0a3d62);
    color: #fff;
    text-decoration: none;
    font-weight: bold;
    padding: 14px;
    border-radius: 10px;
    transition: transform 0.2s ease, background 0.3s ease;
}

.admin-btn:hover {
    transform: translateY(-2px);
    background: linear-gradient(135deg, #0a3d62, #3c6382);
}

.admin-btn.back {
    background: #b33939;
}

.admin-btn.back:hover {
    background: #eb2f06;
}

    </style>
</head>
<body>
    <div class="admin-container">
        <h1>Painel do Administrador</h1>
        <p>Bem-vindo(a) ao painel de administração do <strong>Noteday</strong>! Aqui você pode gerenciar usuários, eventos e o conteúdo do sistema.</p>

        <div class="admin-actions">
            <a href="admin-usuarios.php" class="admin-btn">👥 Gerenciar Usuários</a>
            <a href="index.php" class="admin-btn back">⬅ Voltar à Página Inicial</a>
        </div>
    </div>
</body>
</html>
