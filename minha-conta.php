<?php
require_once 'includes/config.php';
include 'includes/header.php';

// Proteção: precisa estar logado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$usuario_id = $_SESSION['usuario_id'];

// Busca apostilas que o usuário comprou e que já estão com status 'pago'
$sql = "SELECT a.id, a.titulo, a.imagem, p.data_pedido, p.status 
        FROM apostilas a
        INNER JOIN itens_pedido ip ON a.id = ip.apostila_id
        INNER JOIN pedidos p ON ip.pedido_id = p.id
        WHERE p.usuario_id = :user AND p.status = 'pago'
        ORDER BY p.data_pedido DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute([':user' => $usuario_id]);
$compras = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<main class="container" style="margin-top: 40px; min-height: 70vh;">
    <h2 style="color: #0a3d62;">Minhas Apostilas</h2>
    <p>Olá, <strong><?php echo $_SESSION['usuario_nome']; ?></strong>! Aqui estão seus materiais liberados para estudo.</p>

    <div class="grid" style="margin-top: 30px;">
        <?php if (count($compras) > 0): ?>
            <?php foreach ($compras as $item): ?>
                <div class="card" style="border-top: 5px solid #27ae60;">
                    <img src="uploads/capas/<?php echo $item['imagem']; ?>" alt="Capa" onerror="this.src='https://via.placeholder.com/150x200?text=PDF'">
                    <h3><?php echo $item['titulo']; ?></h3>
                    <p style="font-size: 12px; color: #999;">Liberado em: <?php echo date('d/m/Y', strtotime($item['data_pedido'])); ?></p>
                    
                    <a href="download.php?id=<?php echo $item['id']; ?>" class="btn" style="margin-top: 15px; background: #0a3d62;">
                        📥 Baixar Apostila (PDF)
                    </a>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div style="grid-column: 1/-1; text-align: center; padding: 50px; background: white; border-radius: 10px; border: 1px dashed #ccc;">
                <p>Você ainda não possui downloads liberados ou o pagamento está em processamento.</p>
                <a href="index.php" style="color: #27ae60; font-weight: bold; text-decoration: none;">Ir para a Loja</a>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php include 'includes/footer.php'; ?>