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
        // Verifica a senha
        if ($senha === $usuario['senha']) {
            
            // REGISTRA AS INFORMAÇÕES NA SESSÃO (Essencial para o UX e Downloads)
            $_SESSION['usuario_id']    = $usuario['id'];
            $_SESSION['usuario_nome']  = $usuario['nome'];
            $_SESSION['usuario_email'] = $usuario['email']; // ADICIONADO: Agora o sistema sabe quem você é pelo e-mail
            $_SESSION['usuario_tipo']  = $usuario['tipo'];

            // Redirecionamento baseado no tipo de usuário
            if ($usuario['tipo'] == 'admin' || $usuario['tipo'] == 'administrador') {
                header("Location: ../admin/dashboard.php");
            } else {
                header("Location: ../index.php");
            }
            exit;
        } else {
            header("Location: ../login.php?erro=1");
            exit;
        }
    } else {
        header("Location: ../login.php?erro=2");
        exit;
    }
}