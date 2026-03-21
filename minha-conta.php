<?php
require_once 'includes/config.php';
include 'includes/header.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

// Pegamos o e-mail da sessão (é mais seguro que o ID em alguns casos de teste)
$usuario_email = $_SESSION['usuario_email'] ?? ''; 

$sql = "SELECT a.id, a.titulo, a.imagem, p.data_pedido 
        FROM apostilas a
        INNER JOIN itens_pedido ip ON a.id = ip.apostila_id
        INNER JOIN pedidos p ON ip.pedido_id = p.id
        INNER JOIN usuarios u ON p.usuario_id = u.id
        WHERE u.email = :email 
        AND p.status = 'pago'
        ORDER BY p.id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute([':email' => $_SESSION['usuario_email']]);
$compras = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<main class="container" style="margin-top: 40px; min-height: 70vh;">
    <div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 30px;">
        <h2>Minhas Apostilas Liberadas</h2>
        <p>Usuário: <strong><?php echo $_SESSION['usuario_email']; ?></strong></p>
    </div>

    <div class="grid">
        <?php if (count($compras) > 0): ?>
            <?php foreach ($compras as $item): ?>
                <div class="card" style="border-top: 5px solid #27ae60; padding: 20px;">
                    <img src="uploads/capas/<?php echo $item['imagem']; ?>" style="height: 180px; object-fit: cover;">
                    <h3 style="font-size: 1.1rem; margin: 15px 0;"><?php echo $item['titulo']; ?></h3>
                    <a href="download.php?id=<?php echo $item['id']; ?>" class="btn" style="background: #0a3d62;">📥 BAIXAR PDF</a>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div style="grid-column: 1/-1; text-align: center; padding: 40px; border: 2px dashed #ccc;">
                <p>Nenhuma apostila encontrada como "PAGA" para este e-mail no banco de dados.</p>
                <p>Status atual no banco: <strong>Verifique se o pedido está como 'pago' na tabela pedidos.</strong></p>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php include 'includes/footer.php'; ?>