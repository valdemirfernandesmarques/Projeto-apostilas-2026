<?php
require_once '../includes/config.php';
require_once 'admin_check.php';

// --- 1. BUSCA DE DADOS REAIS ---
$sqlVendas = "SELECT metodo, SUM(valor) as total FROM pagamentos WHERE status = 'aprovado' GROUP BY metodo";
$stmtVendas = $pdo->query($sqlVendas);
$dadosVendas = $stmtVendas->fetchAll(PDO::FETCH_ASSOC);

// --- AJUSTE INTELIGENTE DOS MÉTODOS ---
$mapaTotais = [
    'pix' => 0,
    'boleto' => 0,
    'credito' => 0,
    'debito' => 0
];

foreach ($dadosVendas as $v) {
    $metodo = strtolower(trim($v['metodo']));
    $valor  = (float)$v['total'];

    if ($metodo === 'pix') {
        $mapaTotais['pix'] += $valor;
    } elseif ($metodo === 'boleto') {
        $mapaTotais['boleto'] += $valor;
    } elseif ($metodo === 'debito') {
        $mapaTotais['debito'] += $valor;
    } elseif ($metodo === 'credito') {
        $mapaTotais['credito'] += $valor;
    } else {
        $mapaTotais['credito'] += $valor;
    }
}

// --- GRÁFICO ---
$labelsMetodos = [
    'PIX (À Vista)',
    'BOLETO',
    'CARTÃO CRÉDITO (Parcelado)',
    'CARTÃO DÉBITO (À Vista)'
];

$valoresMetodos = [
    $mapaTotais['pix'],
    $mapaTotais['boleto'],
    $mapaTotais['credito'],
    $mapaTotais['debito']
];

$coresMetodos = [
    '#27ae60',
    '#f39c12',
    '#0000FF',
    '#FF0000'
];

// Downloads
$sqlDownloads = "SELECT COUNT(*) as qtd FROM downloads WHERE data_download >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)";
$totalDownloads7Dias = $pdo->query($sqlDownloads)->fetchColumn() ?: 0;

$metaDownloads = 100; 
$percentual = ($totalDownloads7Dias / $metaDownloads) * 100;
if($percentual > 100) $percentual = 100;

// Faturamento
$sqlMes = "SELECT SUM(valor_total) as total FROM pedidos WHERE status = 'pago' AND MONTH(data_pedido) = MONTH(CURRENT_DATE)";
$faturamentoMes = $pdo->query($sqlMes)->fetchColumn();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Dashboard Administrativo</title>
<link rel="stylesheet" href="../assets/style.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
.admin-layout { display: flex; min-height: 100vh; }
.sidebar { width: 250px; background: #0a3d62; color: white; padding: 20px; position: sticky; top: 0; height: 100vh; }
.sidebar a { color: white; display: block; padding: 12px; text-decoration: none; margin-bottom: 5px; border-radius: 5px; transition: 0.3s; }
.sidebar a:hover { background: #3c6382; }
.content { flex: 1; padding: 30px; background: #f5f6fa; }
.card-info { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-left: 6px solid #27ae60; margin-bottom: 30px; }
.charts-container { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; }
.chart-box { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); text-align: center; }
@media (max-width: 900px) { .charts-container { grid-template-columns: 1fr; } }
</style>
</head>

<body>

<div class="admin-layout">
<div class="sidebar">
<h3 style="text-align: center;">Menu Admin</h3><hr><br>
<a href="dashboard.php" style="background: #3c6382;">📊 Dashboard</a>
<a href="gerenciar_apostilas.php">📚 Gerenciar Apostilas</a>
<a href="vendas.php">💰 Vendas Realizadas</a>
<a href="financeiro.php">📉 Relatório Financeiro</a>
<br><hr><br>
<a href="../logout.php" style="color: #ff7675;">Sair</a>
</div>

<div class="content">

<div class="card-info">
<h4 style="margin: 0; color: #666;">Faturamento Total (Mês Atual)</h4>
<h1 style="margin: 10px 0; color: #27ae60;">
R$ <?php echo number_format($faturamentoMes ?? 0, 2, ',', '.'); ?>
</h1>
</div>

<div class="charts-container">

<div class="chart-box">
<h4>Vendas por Forma de Pagamento</h4>
<div style="max-width: 280px; margin: 0 auto;">
<canvas id="chartPagamentos"></canvas>
</div>
</div>

<div class="chart-box">
<h4>Meta de Downloads (Semanal)</h4>
<div style="max-width: 350px; margin: 0 auto;">
<canvas id="chartDownloads"></canvas>
</div>
<h2 style="margin-top: 10px;"><?php echo round($percentual); ?>%</h2>
</div>

</div>
</div>
</div>

<script>

// 🔥 PLUGIN MELHORADO (PONTEIRO + CENTRO)
const gaugeNeedle = {
id: 'gaugeNeedle',
afterDatasetsDraw(chart) {
const { ctx } = chart;
const value = chart.config.data.datasets[0].needleValue;

const angle = Math.PI + (Math.PI * (value / 100));
const cx = chart.getDatasetMeta(0).data[0].x;
const cy = chart.getDatasetMeta(0).data[0].y;

ctx.save();

// ponteiro
ctx.translate(cx, cy);
ctx.rotate(angle);

ctx.beginPath();
ctx.moveTo(0, -4);
ctx.lineTo(120, 0);
ctx.lineTo(0, 4);
ctx.fillStyle = '#2c3e50';
ctx.fill();

// centro (bolinha)
ctx.beginPath();
ctx.arc(0, 0, 6, 0, Math.PI * 2);
ctx.fillStyle = '#000';
ctx.fill();

ctx.restore();

// TEXTO CENTRAL
ctx.font = 'bold 22px Arial';
ctx.fillStyle = '#333';
ctx.textAlign = 'center';
ctx.fillText(value.toFixed(0) + '%', cx, cy - 20);
}
};

// gráfico pagamentos (igual)
new Chart(document.getElementById('chartPagamentos'), {
type: 'doughnut',
data: {
labels: <?php echo json_encode($labelsMetodos); ?>,
datasets: [{
data: <?php echo json_encode($valoresMetodos); ?>,
backgroundColor: <?php echo json_encode($coresMetodos); ?>
}]
},
options: {
plugins: {
legend: { position: 'bottom' }
}
}
});

// 🔥 GAUGE PROFISSIONAL
new Chart(document.getElementById('chartDownloads'), {
type: 'doughnut',
data: {
datasets: [{
data: [30, 40, 30], // zonas
backgroundColor: [
'#e74c3c', // vermelho (baixo)
'#f1c40f', // amarelo (médio)
'#2ecc71'  // verde (bom)
],
needleValue: <?php echo $percentual; ?>,
borderWidth: 0,
circumference: 180,
rotation: 270,
cutout: '70%'
}]
},
options: {
plugins: {
legend: {
display: true,
position: 'bottom',
labels: {
generateLabels: function() {
return [
{ text: 'Baixo', fillStyle: '#e74c3c' },
{ text: 'Médio', fillStyle: '#f1c40f' },
{ text: 'Ótimo', fillStyle: '#2ecc71' }
];
}
}
}
}
},
plugins: [gaugeNeedle]
});

</script>

</body>
</html>