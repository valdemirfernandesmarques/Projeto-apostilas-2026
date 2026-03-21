<?php
require_once 'includes/config.php';
include 'includes/header.php';

$mensagem = "";
$erro = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];

    // 1. Verifica se o e-mail existe no banco
    $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = :e LIMIT 1");
    $stmt->execute([':e' => $email]);
    
    if ($stmt->fetch()) {
        // 2. No mundo real, aqui enviaríamos um e-mail. 
        // Para o seu teste local, vamos apenas simular o sucesso.
        $token = bin2hex(random_bytes(25));
        
        // Salva o token no banco (expira em 1 hora)
        $sql = "INSERT INTO recuperacao_senha (email, token, expiracao) VALUES (:e, :t, DATE_ADD(NOW(), INTERVAL 1 HOUR))";
        $pdo->prepare($sql)->execute([':e' => $email, ':t' => $token]);

        $mensagem = "Um link de recuperação foi enviado para o seu e-mail (Simulação).";
        // Link para você testar no seu navegador:
        $link_teste = "redefinir.php?token=" . $token;
    } else {
        $erro = "E-mail não encontrado em nossa base de dados.";
    }
}
?>

<main class="container" style="display: flex; justify-content: center; align-items: center; min-height: 60vh; padding: 20px;">
    <div style="background: white; padding: 40px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 100%; max-width: 450px;">
        
        <h2 style="text-align: center; color: #0a3d62; margin-bottom: 15px;">Recuperar Senha</h2>
        <p style="text-align: center; color: #666; font-size: 14px; margin-bottom: 25px;">Digite seu e-mail cadastrado para redefinir sua senha de acesso.</p>

        <?php if($mensagem): ?>
            <div style="background: #e8f5e9; color: #2e7d32; padding: 15px; border-radius: 8px; text-align: center; margin-bottom: 20px;">
                ✅ <?php echo $mensagem; ?>
                <br><br>
                <a href="<?php echo $link_teste; ?>" style="color: #0a3d62; font-weight: bold;">[ CLIQUE AQUI PARA TESTAR A REDEFINIÇÃO ]</a>
            </div>
        <?php endif; ?>

        <?php if($erro): ?>
            <div style="background: #ffebee; color: #c62828; padding: 15px; border-radius: 8px; text-align: center; margin-bottom: 20px;">
                ❌ <?php echo $erro; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: bold; color: #0a3d62;">Seu E-mail:</label>
                <input type="email" name="email" required placeholder="Ex: valdemir.m@aluno.ifsc.edu.br"
                       style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; outline: none; box-sizing: border-box;">
            </div>
            <button type="submit" class="btn" style="width: 100%; padding: 15px; font-size: 16px;">Enviar Link de Recuperação</button>
        </form>

        <div style="margin-top: 20px; text-align: center;">
            <a href="login.php" style="color: #0a3d62; text-decoration: none; font-size: 14px;">← Voltar ao Login</a>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>