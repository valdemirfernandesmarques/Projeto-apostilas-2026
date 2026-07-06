<?php
require_once '../includes/config.php';
require_once 'admin_check.php';

$data_inicio_exibir = $_GET['data_inicio'] ?? date('d/m/Y');
$data_fim_exibir    = $_GET['data_fim'] ?? date('d/m/Y');

function br_para_sql($data) {
    $partes = explode('/', $data);
    return (count($partes) == 3) ? "{$partes[2]}-{$partes[1]}-{$partes[0]}" : date('Y-m-d');
}

$inicio_sql = br_para_sql($data_inicio_exibir);
$fim_sql    = br_para_sql($data_fim_exibir);

$sql = "SELECT p.id, u.nome, u.email, pag.metodo, p.valor_total, p.status, p.data_pedido 
        FROM pedidos p 
        INNER JOIN usuarios u ON p.usuario_id = u.id 
        LEFT JOIN pagamentos pag ON p.id = pag.pedido_id
        WHERE p.data_pedido BETWEEN :inicio AND :fim
        ORDER BY p.data_pedido DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute([':inicio' => $inicio_sql . ' 00:00:00', ':fim' => $fim_sql . ' 23:59:59']);
$vendas = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total_periodo = 0;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Relatório de Vendas - PDF</title>
    <style>
        body { font-family: sans-serif; color: #333; padding: 20px; }
        .header { text-align: center; border-bottom: 2px solid #0a3d62; padding-bottom: 10px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: #0a3d62; color: white; padding: 10px; text-align: left; font-size: 12px; }
        td { padding: 10px; border-bottom: 1px solid #ddd; font-size: 11px; }
        .footer { margin-top: 30px; text-align: right; font-weight: bold; font-size: 16px; color: #0a3d62; }
        .no-print { text-align: center; margin-bottom: 20px; }
        .btn-pdf { background: #27ae60; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; text-decoration: none; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>

    <div class="no-print">
        <p>Clique no botão abaixo e escolha <strong>"Salvar como PDF"</strong> no destino da impressora.</p>
        <button onclick="window.print()" class="btn-pdf">📥 GERAR PDF AGORA</button>
        <a href="vendas.php" style="margin-left: 15px; color: #666;">Voltar</a>
    </div>

    <div class="header">
        <h2>Downloads das Apostilas - Relatório de Vendas</h2>
        <p>Período: <?php echo $data_inicio_exibir; ?> até <?php echo $data_fim_exibir; ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>CLIENTE / E-MAIL</th>
                <th>MÉTODO</th>
                <th>DATA</th>
                <th>VALOR</th>
                <th>STATUS</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($vendas as $v): 
                $total_periodo += $v['valor_total'];
                $metodo = !empty($v['metodo']) ? $v['metodo'] : 'cartao';
            ?>
            <tr>
                <td>#<?php echo $v['id']; ?></td>
                <td><?php echo $v['nome']; ?><br><small><?php echo $v['email']; ?></small></td>
                <td><?php echo strtoupper($metodo); ?></td>
                <td><?php echo date('d/m/Y H:i', strtotime($v['data_pedido'])); ?></td>
                <td>R$ <?php echo number_format($v['valor_total'], 2, ',', '.'); ?></td>
                <td><?php echo ($v['status'] == 'pago') ? 'APROVADO' : 'PENDENTE'; ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="footer">
        TOTAL ACUMULADO NO PERÍODO: R$ <?php echo number_format($total_periodo, 2, ',', '.'); ?>
    </div>

    <p style="font-size: 10px; color: #999; margin-top: 50px; text-align: center;">
        Relatório gerado em <?php echo date('d/m/Y H:i:s'); ?> - Sistema Administrativo v1.0
    </p>

</body>
</html>