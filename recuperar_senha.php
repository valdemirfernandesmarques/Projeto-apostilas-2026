<?php
require_once 'includes/config.php';

// Importar as classes do PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

// Carregamento dos arquivos da biblioteca
require_once 'lib/phpmailer/Exception.php';
require_once 'lib/phpmailer/PHPMailer.php';
require_once 'lib/phpmailer/SMTP.php';

$mensagem = ""; 
$erro = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitização do e-mail vindo do formulário
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    
    if (!$email) {
        $erro = "Por favor, insira um e-mail válido.";
    } else {
        // 1. Verifica se o e-mail existe no banco de dados
        $stmt = $pdo->prepare("SELECT nome FROM usuarios WHERE email = :e LIMIT 1");
        $stmt->execute([':e' => $email]);
        $usuario = $stmt->fetch();
        
        if ($usuario) {
            // 2. Gera um Token de segurança forte (64 caracteres)
            $token = bin2hex(random_bytes(32));
            
            // Salva o pedido de recuperação no banco
            $sql = "INSERT INTO recuperacao_senha (email, token, expiracao) VALUES (:email, :token, DATE_ADD(NOW(), INTERVAL 1 HOUR))";
            $stmt_insert = $pdo->prepare($sql);
            $stmt_insert->execute([
                ':email' => $email, 
                ':token' => $token
            ]);
            
            // 3. DETECÇÃO AUTOMÁTICA DE URL (Pronto para Produção)
            $protocolo = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? "https" : "http";
            $dominio = $_SERVER['HTTP_HOST'];
            
            // Ajuste o caminho abaixo se mudar o nome da pasta na hospedagem
            $caminho_projeto = "/projetos/download%20das%20apostilas"; 
            $link = $protocolo . "://" . $dominio . $caminho_projeto . "/redefinir.php?token=" . $token;

            $mail = new PHPMailer(true);

            try {
                // Configurações SMTP para Gmail
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'downloadsdasapostilas@gmail.com'; 
                $mail->Password   = 'dseraoeencifruai'; // SUA NOVA CHAVE DE APP ATUALIZADA
                $mail->SMTPSecure = 'tls'; 
                $mail->Port       = 587;
                $mail->CharSet    = 'UTF-8';

                // Opções de SSL para aceitar conexões locais e de servidores de hospedagem
                $mail->SMTPOptions = array(
                    'ssl' => array(
                        'verify_peer' => false,
                        'verify_peer_name' => false,
                        'allow_self_signed' => true
                    )
                );

                // Configurações do remetente e destinatário
                $mail->setFrom('downloadsdasapostilas@gmail.com', 'Download das Apostilas');
                $mail->addAddress($email); 

                // Conteúdo do e-mail formatado profissionalmente
                $mail->isHTML(true);
                $mail->Subject = 'Recuperação de Senha - Download das Apostilas';
                $mail->Body    = "
                    <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; border: 1px solid #ddd; border-radius: 10px; padding: 20px; line-height: 1.6; color: #333;'>
                        <h2 style='color: #0a3d62; text-align: center;'>Redefinição de Senha</h2>
                        <p>Olá, <strong>" . htmlspecialchars($usuario['nome']) . "</strong>!</p>
                        <p>Você solicitou a alteração da sua senha de acesso. Clique no botão abaixo para criar uma nova senha:</p>
                        <div style='text-align: center; margin: 30px 0;'>
                            <a href='$link' style='background: #27ae60; color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px; font-weight: bold; display: inline-block;'>REDEFINIR MINHA SENHA</a>
                        </div>
                        <p style='font-size: 12px; color: #666;'>Este link é válido por apenas 1 hora. Se não foi você quem solicitou, ignore este e-mail.</p>
                        <hr style='border: 0; border-top: 1px solid #eee;'>
                        <p style='font-size: 11px; color: #888; text-align: center;'>&copy; " . date('Y') . " Equipe Download das Apostilas</p>
                    </div>";

                $mail->send();
                $mensagem = "Sucesso! Verifique seu e-mail para criar uma nova senha.";
            } catch (Exception $e) {
                $erro = "Houve um problema técnico ao enviar o e-mail. Verifique sua conexão.";
            }
        } else {
            $erro = "O e-mail informado não foi encontrado em nossa base.";
        }
    }
}

include 'includes/header.php';
?>

<main class="container" style="display: flex; justify-content: center; align-items: center; min-height: 60vh; padding: 20px;">
    <div style="background: white; padding: 40px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 100%; max-width: 450px;">
        <h2 style="text-align: center; color: #0a3d62; margin-bottom: 20px;">Recuperar Senha</h2>
        
        <?php if($mensagem) echo "<div style='background:#e8f5e9; color:#2e7d32; padding:15px; border-radius:8px; margin-bottom:20px; text-align:center; font-size:14px;'>✅ $mensagem</div>"; ?>
        <?php if($erro) echo "<div style='background:#ffebee; color:#c62828; padding:15px; border-radius:8px; margin-bottom:20px; text-align:center; font-size:14px;'>❌ $erro</div>"; ?>

        <form method="POST" action="">
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: bold; color: #0a3d62;">Digite seu e-mail cadastrado:</label>
                <input type="email" name="email" required placeholder="exemplo@gmail.com" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; outline: none;">
            </div>
            <button type="submit" class="btn" style="width: 100%; padding: 15px; margin-top: 10px; font-weight: bold; font-size: 16px;">Enviar Link de Recuperação</button>
        </form>

        <div style="margin-top: 25px; text-align: center;">
            <a href="login.php" style="color: #0a3d62; text-decoration: none; font-size: 14px;">← Voltar para o Login</a>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>