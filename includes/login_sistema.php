<?php
// Inclui a conexão e inicia a sessão
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    // Busca o usuário pelo e-mail
    $sql = "SELECT * FROM usuarios WHERE email = :email LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':email', $email);
    $stmt->execute();
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario) {
        // Verifica a senha (usando a senha que você definiu: administrador@1925)
        if ($senha === $usuario['senha']) {
            
            // Registra as informações na sessão do navegador
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nome'] = $usuario['nome'];
            $_SESSION['usuario_tipo'] = $usuario['tipo']; // 'admin' ou 'cliente'

            // Se for admin, vai para a dashboard (que criaremos depois)
            // Se for cliente, volta para a home
            if ($usuario['tipo'] == 'admin') {
                header("Location: ../admin/dashboard.php");
            } else {
                header("Location: ../index.php");
            }
            exit;
        } else {
            // Senha errada
            header("Location: ../login.php?erro=1");
            exit;
        }
    } else {
        // E-mail não encontrado
        header("Location: ../login.php?erro=2");
        exit;
    }
}