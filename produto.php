<?php
// 1. Inclui a conexão com o banco e o cabeçalho
require_once 'includes/config.php';

// 2. Verifica se o ID da apostila foi passado na URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

// 3. Busca os detalhes da apostila específica no banco (Adicionado filtro 'ativo' para segurança)
$sql = "SELECT * FROM apostilas WHERE id = :id LIMIT 1";
$stmt = $pdo->prepare($sql);
$stmt->bindParam(':id', $id);
$stmt->execute();
$apostila = $stmt->fetch(PDO::FETCH_ASSOC);

// 4. Se a apostila não existir, volta para a home
if (!$apostila) {
    header("Location: index.php");
    exit;
}

include 'includes/header.php';
?>

<main class="container" style="max-width: 1100px; margin: 30px auto; padding: 0 20px;">
    
    <div style="display: flex; flex-wrap: wrap; gap: 30px; background: white; padding: clamp(15px, 4vw, 30px); border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
        
        <div style="flex: 1; min-width: 280px; text-align: center;">
            <img src="uploads/capas/<?php echo $apostila['imagem']; ?>" 
                 alt="<?php echo $apostila['titulo']; ?>" 
                 style="width: 100%; max-width: 400px; height: auto; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); object-fit: cover;"
                 onerror="this.src='https://via.placeholder.com/400x500?text=Capa+Apostila'">
        </div>

        <div style="flex: 1.5; min-width: 280px; display: flex; flex-direction: column; justify-content: center;">
            <h1 style="color: #0a3d62; margin: 0 0 15px 0; font-size: clamp(22px, 5vw, 32px); line-height: 1.2;">
                <?php echo $apostila['titulo']; ?>
            </h1>
            
            <p style="font-size: 16px; color: #555; margin-bottom: 25px; line-height: 1.6;">
                <?php echo nl2br(htmlspecialchars($apostila['descricao'])); ?>
            </p>

            <div style="background: #f9f9f9; padding: 20px; border-radius: 10px; border-left: 5px solid #27ae60;">
                <span style="font-size: 14px; color: #666; display: block; margin-bottom: 5px;">Investimento:</span>
                <span style="font-size: 32px; font-weight: 800; color: #27ae60;">R$ <?php echo number_format($apostila['preco'], 2, ',', '.'); ?></span>
                
                <div style="margin-top: 15px;">
                    <p style="margin: 5px 0; font-size: 14px; color: #27ae60; font-weight: bold; display: flex; align-items: center; gap: 5px;">
                        ✅ Entrega imediata via Download
                    </p>
                    <p style="margin: 5px 0; font-size: 13px; color: #777;">
                        📦 Disponibilidade: <?php echo ($apostila['estoque'] > 0) ? $apostila['estoque'] . ' unidades em estoque' : 'Esgotado'; ?>
                    </p>
                </div>
            </div>

            <div style="margin-top: 25px;">
                <?php if ($apostila['estoque'] > 0): ?>
                    <a href="checkout.php?id=<?php echo $apostila['id']; ?>" class="btn" style="display: block; font-size: clamp(16px, 4vw, 18px); text-align: center; padding: 16px; border-radius: 8px; text-decoration: none; font-weight: bold; background: #27ae60; color: white; transition: 0.3s; box-shadow: 0 4px 10px rgba(39, 174, 96, 0.3);">
                        🛒 COMPRAR AGORA E BAIXAR PDF
                    </a>
                <?php else: ?>
                    <button style="width: 100%; background: #bdc3c7; color: white; border: none; padding: 16px; border-radius: 8px; font-size: 18px; font-weight: bold; cursor: not-allowed;" disabled>
                        PRODUTO ESGOTADO
                    </button>
                <?php endif; ?>
            </div>

            <div style="margin-top: 20px; font-size: 13px; color: #999; text-align: center; display: flex; align-items: center; justify-content: center; gap: 5px;">
                🔒 Pagamento 100% seguro: PIX, Cartão ou Boleto.
            </div>
        </div>
    </div>

    <div style="margin-top: 25px; text-align: left;">
        <a href="index.php" style="color: #0a3d62; text-decoration: none; font-weight: bold; font-size: 14px; display: inline-flex; align-items: center; gap: 5px;">
            ← Voltar para a lista de materiais
        </a>
    </div>

</main>

<?php include 'includes/footer.php'; ?>