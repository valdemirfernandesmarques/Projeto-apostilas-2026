<?php
require_once 'includes/config.php';
include 'includes/header.php';

$token = $_GET['token'] ?? '';
$sucesso = false;
$erro = "";

// 1. Verifica se o token é válido e não expirou
$stmt = $pdo->prepare("SELECT * FROM recuperacao_senha WHERE token = :t AND expiracao > NOW() AND usado = 0 LIMIT 1");
$stmt->execute([':t' => $token]);
$registro = $stmt->fetch();

if (!$registro) {
    $erro = "Este link é inválido ou já expirou. Por favor, solicite a recuperação novamente.";
}

// 2. Processa a nova senha
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $registro) {
    $nova_senha = $_POST['senha'];
    $confirmar = $_POST['confirmar'];

    if ($nova_senha === $confirmar) {
        // Atualiza a senha do usuário
        $sqlUser = "UPDATE usuarios SET senha = :s WHERE email = :e";
        $pdo->prepare($sqlUser)->execute([':s' => $nova_senha, ':e' => $registro['email']]);

        // Marca o token como usado para ninguém usar de novo (Segurança UX)
        $pdo->prepare("UPDATE recuperacao_senha SET usado = 1 WHERE token = :t")->execute([':t' => $token]);
        
        $sucesso = true;
    } else {
        $erro = "As senhas não coincidem!";
    }
}
?>

<main class="container" style="display: flex; justify-content: center; padding: 50px 0;">
    <div style="background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 100%; max-width: 450px;">
        
        <h2 style="text-align: center; color: #0a3d62;">Nova Senha</h2>

        <?php if ($sucesso): ?>
            <div style="background: #e8f5e9; color: #27ae60; padding: 15px; border-radius: 5px; text-align: center;">
                <strong>Sucesso!</strong> Sua senha foi alterada.
                <br><br>
                <a href="login.php" class="btn">Fazer Login agora</a>
            </div>
        <?php else: ?>

            <?php if ($erro): ?>
                <p style="color: red; text-align: center; font-size: 14px;"><?php echo $erro; ?></p>
            <?php endif; ?>

            <?php if ($registro): ?>
                <form method="POST">
                    <div style="margin-bottom: 15px;">
                        <label>Nova Senha:</label>
                        <input type="password" name="senha" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                    </div>
                    <div style="margin-bottom: 20px;">
                        <label>Confirmar Nova Senha:</label>
                        <input type="password" name="confirmar" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                    </div>
                    <button type="submit" class="btn" style="width: 100%;">Salvar Nova Senha</button>
                </form>
            <?php endif; ?>

        <?php endif; ?>

    </div>
</main>

<?php include 'includes/footer.php'; ?>