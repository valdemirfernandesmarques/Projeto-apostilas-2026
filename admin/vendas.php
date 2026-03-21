<?php
require_once '../includes/config.php';
require_once 'admin_check.php';

// Lógica para Aprovação Manual (Simulando Webhook)
if (isset($_GET['confirmar_id'])) {
    $id_pedido = $_GET['confirmar_id'];
    
    try {
        $pdo->beginTransaction();

        // Atualiza status do pedido
        $pdo->prepare("UPDATE pedidos SET status = 'pago' WHERE id = :id")->execute([':id' => $id_pedido]);
        
        // Atualiza status do pagamento (MANTENDO O MÉTODO ORIGINAL)
        $pdo->prepare("UPDATE pagamentos SET status = 'aprovado', data_pagamento = NOW() WHERE pedido_id = :id")
            ->execute([':id' => $id_pedido]);

        $pdo->commit();
        header("Location: vendas.php?sucesso=1");
        exit;
    } catch (Exception $e) {
        $pdo->rollBack();
        die("Erro ao aprovar: " . $e->getMessage());
    }
}

$vendas = $pdo->query("SELECT p.*, u.nome as cliente, u.email, pag.metodo 
                       FROM pedidos p 
                       INNER JOIN usuarios u ON p.usuario_id = u.id 
                       LEFT JOIN pagamentos pag ON p.id = pag.pedido_id
                       ORDER BY p.data_pedido DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Vendas - Admin</title>
    <link rel="stylesheet" href="../assets/style.css">
    <style>
        .admin-layout { display: flex; min-height: 100vh; }
        .sidebar { width: 250px; background: #0a3d62; color: white; padding: 20px; }
        .sidebar a { color: white; display: block; padding: 10px; text-decoration: none; margin-bottom: 5px; border-radius: 5px; }
        .content { flex: 1; padding: 30px; background: #f5f6fa; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 10px; overflow: hidden; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        .status-pago { color: #27ae60; font-weight: bold; }
        .status-pendente { color: #e67e22; font-weight: bold; }
        .badge-metodo { background: #eee; padding: 3px 8px; border-radius: 5px; font-size: 11px; text-transform: uppercase; }
    </style>
</head>
<body>
<div class="admin-layout">
    <div class="sidebar">
        <h3>Menu Admin</h3><hr><br>
        <a href="dashboard.php">📊 Dashboard</a>
        <a href="gerenciar_apostilas.php">📚 Gerenciar Apostilas</a>
        <a href="vendas.php" style="background: #27ae60;">💰 Vendas Realizadas</a>
        <a href="../logout.php">🚪 Sair</a>
    </div>

    <div class="content">
        <h1>Relatório de Vendas</h1>
        <table>
            <thead>
                <tr>
                    <th>Pedido</th>
                    <th>Cliente</th>
                    <th>Método</th>
                    <th>Valor</th>
                    <th>Status</th>
                    <th>Ação</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($vendas as $v): ?>
                <tr>
                    <td>#<?php echo $v['id']; ?></td>
                    <td><?php echo $v['cliente']; ?><br><small><?php echo $v['email']; ?></small></td>
                    <td><span class="badge-metodo"><?php echo $v['metodo'] ?? 'N/D'; ?></span></td>
                    <td>R$ <?php echo number_format($v['valor_total'], 2, ',', '.'); ?></td>
                    <td class="status-<?php echo $v['status']; ?>"><?php echo strtoupper($v['status']); ?></td>
                    <td>
                        <?php if($v['status'] == 'pendente'): ?>
                            <a href="vendas.php?confirmar_id=<?php echo $v['id']; ?>" class="btn" style="padding: 5px 10px; font-size: 12px;">Aprovar Pagamento</a>
                        <?php else: ?>
                            ✅ Pago
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>