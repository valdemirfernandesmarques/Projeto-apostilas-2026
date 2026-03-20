<?php
// 1. Inclui a conexão com o banco e o cabeçalho
require_once 'includes/config.php';

// 2. Verifica se o ID da apostila foi passado na URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

// 3. Busca os detalhes da apostila específica no banco
$sql = "SELECT * FROM apostilas WHERE id = :id AND ativo = TRUE LIMIT 1";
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

<main class="container" style="margin-top: 50px; margin-bottom: 50px;">
    
    <div style="display: flex; flex-wrap: wrap; gap: 40px; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
        
        <!-- COLUNA DA IMAGEM (ESQUERDA) -->
        <div style="flex: 1; min-width: 300px;">
            <img src="uploads/capas/<?php echo $apostila['imagem']; ?>" 
                 alt="<?php echo $apostila['titulo']; ?>" 
                 style="width: 100%; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);"
                 onerror="this.src='https://via.placeholder.com/400x500?text=Capa+Apostila'">
        </div>

        <!-- COLUNA DAS INFORMAÇÕES (DIREITA) -->
        <div style="flex: 1.5; min-width: 300px;">
            <h1 style="color: #0a3d62; margin-bottom: 15px;"><?php echo $apostila['titulo']; ?></h1>
            
            <p style="font-size: 18px; color: #555; margin-bottom: 25px;">
                <?php echo nl2br($apostila['descricao']); ?>
            </p>

            <div style="background: #f9f9f9; padding: 20px; border-radius: 10px; border-left: 5px solid #27ae60;">
                <span style="font-size: 14px; color: #666; display: block; margin-bottom: 5px;">Preço de lançamento:</span>
                <span class="preco" style="font-size: 32px;">R$ <?php echo number_format($apostila['preco'], 2, ',', '.'); ?></span>
                
                <p style="margin-top: 10px; font-size: 14px; color: #27ae60; font-weight: bold;">
                    ✅ Entrega imediata via Download após o pagamento
                </p>
                <p style="font-size: 14px; color: #666;">
                    📦 Estoque disponível: <?php echo $apostila['estoque']; ?> unidades
                </p>
            </div>

            <div style="margin-top: 30px;">
                <?php if ($apostila['estoque'] > 0): ?>
                    <!-- Link para o Checkout passando o ID do produto -->
                    <a href="checkout.php?id=<?php echo $apostila['id']; ?>" class="btn" style="font-size: 18px; text-align: center; padding: 15px;">
                        🛒 COMPRAR AGORA E BAIXAR PDF
                    </a>
                <?php else: ?>
                    <button class="btn" style="background: #ccc; cursor: not-allowed; font-size: 18px;" disabled>
                        PRODUTO ESGOTADO
                    </button>
                <?php endif; ?>
            </div>

            <div style="margin-top: 20px; font-size: 13px; color: #999; text-align: center;">
                🔒 Pagamento 100% seguro via Cartão, PIX ou Boleto.
            </div>
        </div>

    </div>

    <!-- BOTÃO VOLTAR -->
    <div style="margin-top: 30px;">
        <a href="index.php" style="color: #0a3d62; text-decoration: none; font-weight: bold;">← Voltar para a lista</a>
    </div>

</main>

<?php include 'includes/footer.php'; ?>