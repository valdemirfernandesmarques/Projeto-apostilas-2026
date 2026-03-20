<?php
require_once 'includes/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];

    // 1. Verifica se o e-mail existe no banco
    $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = :email");
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch();

    if ($user) {
        // 2. Gera um token aleatório e data de expiração (1 hora)
        $token = bin2hex(random_bytes(32));
        $expiracao = date("Y-m-d H:i:s", strtotime('+1 hour'));

        // 3. Salva na tabela de recuperação
        $sql = "INSERT INTO recuperacao_senha (email, token, expiracao) VALUES (:e, :t, :ex)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':e' => $email, ':t' => $token, ':ex' => $expiracao]);

        // 4. Aqui enviamos o e-mail (Simulação para localhost)
        // O link real seria: seu-dominio.com/redefinir.php?token=$token
        echo "<div style='text-align:center; margin-top:50px;'>
                <h2>Simulação de E-mail Enviada!</h2>
                <p>Para testar no seu computador, clique no link abaixo como se estivesse no seu e-mail:</p>
                <a href='redefinir.php?token=$token' style='color:blue;'>Redefinir Senha de $email</a>
              </div>";
    } else {
        header("Location: recuperar_senha.php?erro=email_nao_encontrado");
    }
}