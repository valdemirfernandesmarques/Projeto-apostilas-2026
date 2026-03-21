<?php
require_once 'includes/config.php';
include 'includes/header.php';

$pedido_id = $_GET['pedido'] ?? 0;
$metodo    = $_GET['metodo'] ?? '';
?>

<main class="container" style="margin-top: 50px; text-align: center; min-height: 60vh;">
    <div style="background: white; padding: 40px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); max-width: 600px; margin: auto;">
        
        <h2 style="color: #0a3d62;">Pedido #<?php echo $pedido_id; ?> Gerado!</h2>
        <p style="font-size: 18px; margin: 20px 0;">Você escolheu pagar via: <strong><?php echo strtoupper($metodo); ?></strong></p>

        <?php if($metodo == 'pix'): ?>
            <div style="background: #e8f5e9; padding: 20px; border-radius: 10px; border: 2px dashed #27ae60;">
                <p>Escaneie o QR Code ou copie a chave PIX abaixo:</p>
                <div style="background: #ddd; width: 200px; height: 200px; margin: 20px auto; display: flex; align-items: center; justify-content: center;">
                    [QR CODE PIX]
                </div>
                <code style="display: block; background: #fff; padding: 10px; border: 1px solid #ccc;">chave-pix-exemplo-123456</code>
                <br>
                <button class="btn" onclick="alert('Chave Copiada!')">Copiar Chave PIX</button>
            </div>
        <?php elseif($metodo == 'boleto'): ?>
            <div style="background: #fff3e0; padding: 20px; border-radius: 10px; border: 2px dashed #e67e22;">
                <p>Seu boleto foi gerado com sucesso.</p>
                <button class="btn" style="background: #e67e22;">Visualizar Boleto PDF</button>
            </div>
        <?php else: ?>
            <p>Siga as instruções na tela do seu cartão para confirmar.</p>
        <?php endif; ?>

        <p style="margin-top: 30px; font-size: 14px; color: #666;">
            💡 Assim que o pagamento for confirmado, você receberá um e-mail e o botão de <strong>Download</strong> será liberado na sua conta.
        </p>
        
        <a href="minha-conta.php" style="display: inline-block; margin-top: 20px; color: #0a3d62; text-decoration: none; font-weight: bold;">← Download pronto para baixar</a>
    </div>
</main>

<?php include 'includes/footer.php'; ?>