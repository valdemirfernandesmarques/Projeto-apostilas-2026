<?php
require_once 'includes/config.php';
include 'includes/header.php';

$erro = "";
$sucesso = "";

// Pegamos o token da URL com segurança
$token = filter_input(INPUT_GET, 'token', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

if (empty($token)) {
    $erro = "Token de recuperação ausente. Por favor, use o link enviado ao seu e-mail.";
} else {
    // 1. Verifica se o token existe, não foi usado e ainda é válido (1 hora)
    $stmt = $pdo->prepare("SELECT * FROM recuperacao_senha WHERE token = :t AND usado = 0 AND expiracao > NOW() LIMIT 1");
    $stmt->execute([':t' => $token]);
    $pedido = $stmt->fetch();

    if (!$pedido) {
        $erro = "Este link é inválido ou já expirou. Solicite uma nova recuperação de senha.";
    }
}

// 2. Processa a troca de senha se o formulário for enviado
if ($_SERVER['REQUEST_METHOD'] == 'POST' && !$erro) {
    $nova_senha = $_POST['senha'];
    $confirmar_senha = $_POST['confirmar_senha'];

    if (strlen($nova_senha) < 6) {
        $erro = "A nova senha deve ter no mínimo 6 caracteres.";
    } elseif ($nova_senha !== $confirmar_senha) {
        $erro = "As senhas digitadas não coincidem.";
    } else {
        try {
            // Iniciamos uma transação para garantir que tudo seja gravado corretamente
            $pdo->beginTransaction();

            // Criamos o Hash seguro da nova senha
            $senha_hash = password_hash($nova_senha, PASSWORD_DEFAULT);
            
            // Atualizamos a senha do usuário
            $update = $pdo->prepare("UPDATE usuarios SET senha = :s WHERE email = :e");
            $update->execute([':s' => $senha_hash, ':e' => $pedido['email']]);

            // Desativamos o token para que não possa ser usado novamente (Segurança)
            $marcar_usado = $pdo->prepare("UPDATE recuperacao_senha SET usado = 1 WHERE id = :id");
            $marcar_usado->execute([':id' => $pedido['id']]);

            $pdo->commit();
            $sucesso = "Sua senha foi atualizada com sucesso! Você já pode entrar com sua nova senha.";
            
        } catch (Exception $e) {
            $pdo->rollBack();
            $erro = "Ocorreu um erro técnico ao salvar a senha. Tente novamente mais tarde.";
        }
    }
}
?>

<main class="container" style="display: flex; justify-content: center; align-items: center; min-height: 70vh; padding: 20px;">
    <div style="background: white; padding: 40px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 100%; max-width: 450px; box-sizing: border-box;">
        
        <h2 style="text-align: center; color: #0a3d62; margin-bottom: 20px; font-size: 24px;">Nova Senha</h2>
        
        <?php if($erro): ?>
            <div style="background: #ffebee; color: #c62828; padding: 15px; border-radius: 8px; text-align: center; margin-bottom: 20px; border: 1px solid #ffcdd2; font-size: 14px;">
                ❌ <?php echo $erro; ?>
                <br><br>
                <a href="recuperar_senha.php" style="color: #c62828; font-weight: bold; text-decoration: underline;">Solicitar novo link</a>
            </div>
        <?php endif; ?>

        <?php if($sucesso): ?>
            <div style="background: #e8f5e9; color: #2e7d32; padding: 15px; border-radius: 8px; text-align: center; margin-bottom: 20px; border: 1px solid #c8e6c9; font-size: 14px;">
                ✅ <?php echo $sucesso; ?>
                <br><br>
                <a href="login.php" class="btn" style="text-decoration: none; display: inline-block; padding: 12px 30px;">Fazer Login Agora</a>
            </div>
        <?php else: ?>
            
            <?php if(!$erro): ?>
            <p style="text-align: center; color: #666; font-size: 14px; margin-bottom: 25px; line-height: 1.4;">Crie uma nova senha segura para acessar sua conta.</p>
            
            <form method="POST">
                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: bold; color: #0a3d62;">Nova Senha:</label>
                    <input type="password" name="senha" required placeholder="Mínimo 6 caracteres" 
                           style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; outline: none; font-size: 16px;">
                </div>
                <div style="margin-bottom: 25px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: bold; color: #0a3d62;">Confirmar Senha:</label>
                    <input type="password" name="confirmar_senha" required placeholder="Digite novamente" 
                           style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; outline: none; font-size: 16px;">
                </div>
                <button type="submit" class="btn" style="width: 100%; padding: 15px; font-weight: bold; font-size: 16px; cursor: pointer;">SALVAR NOVA SENHA</button>
            </form>
            <?php endif; ?>
            
        <?php endif; ?>

        <div style="margin-top: 30px; text-align: center; border-top: 1px solid #eee; padding-top: 20px;">
            <a href="login.php" style="color: #666; text-decoration: none; font-size: 13px;">Voltar para o Login</a>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>