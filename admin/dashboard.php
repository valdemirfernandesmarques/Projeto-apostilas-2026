<?php
require_once '../includes/config.php';
require_once 'admin_check.php';

// --- 1. BUSCA DE DADOS REAIS PARA OS GRÁFICOS ---

// A. Faturamento Real por Método (PIX, Cartão, Boleto)
$sqlVendas = "SELECT metodo, SUM(valor) as total FROM pagamentos WHERE status = 'aprovado' GROUP BY metodo";
$stmtVendas = $pdo->query($sqlVendas);
$dadosVendas = $stmtVendas->fetchAll(PDO::FETCH_ASSOC);

// Prepara os dados para o gráfico de pizza (JS)
$labelsMetodos = [];
$valoresMetodos = [];
foreach ($dadosVendas as $v) {
    $labelsMetodos[] = strtoupper($v['metodo']);
    $valoresMetodos[] = $v['total'];
}

// B. Downloads Reais dos Últimos 7 Dias (Gráfico de Linha)
$sqlDownloads = "SELECT DATE(data_download) as dia, COUNT(*) as qtd 
                 FROM downloads 
                 WHERE data_download >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
                 GROUP BY DATE(data_download) 
                 ORDER BY dia ASC";
$stmtDown = $pdo->query($sqlDownloads);
$dadosDownloads = $stmtDown->fetchAll(PDO::FETCH_ASSOC);

// Prepara os dados para o gráfico de linha (JS)
$labelsDias = [];
$valoresDownloads = [];
foreach ($dadosDownloads as $d) {
    $labelsDias[] = date('d/m', strtotime($d['dia']));
    $valoresDownloads[] = $d['qtd'];
}

// C. Resumo de Faturamento Mensal Real
$sqlMes = "SELECT SUM(valor_total) as total FROM pedidos WHERE status = 'pago' AND MONTH(data_pedido) = MONTH(CURRENT_DATE)";
$faturamentoMes = $pdo->query($sqlMes)->fetchColumn();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Painel Administrativo - Real</title>
    <link rel="stylesheet" href="../assets/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .admin-layout { display: flex; min-height: 100vh; }
        .sidebar { width: 250px; background: #0a3d62; color: white; padding: 20px; }
        .sidebar a { color: white; display: block; padding: 10px; text-decoration: none; margin-bottom: 5px; border-radius: 5px; }
        .content { flex: 1; padding: 30px; background: #f5f6fa; }
        .cards-resumo { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .card-info { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); border-top: 4px solid #27ae60; }
        .charts-container { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; }
        @media (max-width: 768px) { .charts-container { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

<div class="admin-layout">
    <div class="sidebar">
        <h3>Menu Admin</h3><hr><br>
        <a href="dashboard.php" style="background: #3c6382;">📊 Dashboard</a>
        <a href="gerenciar_apostilas.php">📚 Gerenciar Apostilas</a>
        <a href="vendas.php">💰 Vendas Realizadas</a>
        <a href="../logout.php">🚪 Sair</a>
    </div>

    <div class="content">
        <h1>Dashboard Real</h1>
        
        <div class="cards-resumo">
            <div class="card-info">
                <h4>Faturamento (Mês Atual)</h4>
                <p style="font-size: 24px; font-weight: bold; color: #27ae60;">
                    R$ <?php echo number_format($faturamentoMes ?? 0, 2, ',', '.'); ?>
                </p>
            </div>
        </div>

        <div class="charts-container">
            <!-- GRÁFICO DE MÉTODOS DE PAGAMENTO -->
            <div style="background: white; padding: 20px; border-radius: 10px;">
                <h4>Vendas por Método (R$)</h4>
                <canvas id="chartPagamentos"></canvas>
            </div>

            <!-- GRÁFICO DE DOWNLOADS -->
            <div style="background: white; padding: 20px; border-radius: 10px;">
                <h4>Volume de Downloads (7 dias)</h4>
                <canvas id="chartDownloads"></canvas>
            </div>
        </div>
    </div>
</div>

<script>
// --- GRÁFICO DE PIZZA (PAGAMENTOS REAIS) ---
const ctxPag = document.getElementById('chartPagamentos');
new Chart(ctxPag, {
    type: 'pie',
    data: {
        labels: <?php echo json_encode($labelsMetodos); ?>,
        datasets: [{
            data: <?php echo json_encode($valoresMetodos); ?>,
            backgroundColor: ['#27ae60', '#0a3d62', '#e67e22', '#d63031']
        }]
    }
});

// --- GRÁFICO DE LINHA (DOWNLOADS REAIS) ---
const ctxDown = document.getElementById('chartDownloads');
new Chart(ctxDown, {
    type: 'line',
    data: {
        labels: <?php echo json_encode($labelsDias); ?>,
        datasets: [{
            label: 'Downloads Efetuados',
            data: <?php echo json_encode($valoresDownloads); ?>,
            borderColor: '#0a3d62',
            backgroundColor: 'rgba(10, 61, 98, 0.1)',
            fill: true,
            tension: 0.3
        }]
    }
});
</script>

</body>
</html>