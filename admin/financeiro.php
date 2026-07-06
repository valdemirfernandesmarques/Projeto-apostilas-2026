<?php
require_once '../includes/config.php';
require_once 'admin_check.php';

// 1. PROCESSAMENTO DAS DATAS (Converte BR para SQL se houver busca)
$data_inicio_exibir = $_GET['data_inicio'] ?? date('d/m/Y', strtotime('-30 days'));
$data_fim_exibir    = $_GET['data_fim'] ?? date('d/m/Y');

// Função para validar e converter data para formato SQL (Y-m-d)
function br_para_sql($data) {
    $partes = explode('/', $data);
    if (count($partes) == 3) {
        $dia = (int)$partes[0];
        $mes = (int)$partes[1];
        $ano = (int)$partes[2];

        // Validação extra no PHP: se a data for impossível, retorna hoje
        if (checkdate($mes, $dia, $ano)) {
            return sprintf('%04d-%02d-%02d', $ano, $mes, $dia);
        }
    }
    return date('Y-m-d');
}

$inicio_sql = br_para_sql($data_inicio_exibir);
$fim_sql    = br_para_sql($data_fim_exibir);

// 2. BUSCAR SOMA TOTAL
$sql_total = "SELECT SUM(valor_total) as bruto, COUNT(id) as qtd FROM pedidos 
              WHERE status = 'pago' AND data_pedido BETWEEN :inicio AND :fim";
$stmt = $pdo->prepare($sql_total);
$stmt->execute([':inicio' => $inicio_sql . ' 00:00:00', ':fim' => $fim_sql . ' 23:59:59']);
$res_geral = $stmt->fetch(PDO::FETCH_ASSOC);

// 3. BUSCAR VENDAS POR TIPO DE APOSTILA
$sql_tipos = "SELECT a.titulo, COUNT(ip.id) as total_vendas, SUM(p.valor_total) as subtotal
              FROM itens_pedido ip
              JOIN apostilas a ON ip.apostila_id = a.id
              JOIN pedidos p ON ip.pedido_id = p.id
              WHERE p.status = 'pago' AND p.data_pedido BETWEEN :inicio AND :fim
              GROUP BY a.id";
$stmt_tipos = $pdo->prepare($sql_tipos);
$stmt_tipos->execute([':inicio' => $inicio_sql . ' 00:00:00', ':fim' => $fim_sql . ' 23:59:59']);
$vendas_tipo = $stmt_tipos->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Relatório Financeiro - Admin</title>
    <link rel="stylesheet" href="../assets/style.css">
    <style>
        .admin-layout { display: flex; min-height: 100vh; }
        .sidebar { width: 250px; background: #0a3d62; color: white; padding: 20px; position: sticky; top: 0; height: 100vh; }
        .sidebar a { color: white; display: block; padding: 12px; text-decoration: none; margin-bottom: 5px; border-radius: 5px; transition: 0.3s; }
        .sidebar a:hover { background: #3c6382; }
        .content { flex: 1; padding: 30px; background: #f5f6fa; }
        .card-financeiro { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 20px; }
        .grid-resumo { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; }
        table th { background: #0a3d62; color: white; padding: 12px; text-align: left; }
        table td { padding: 12px; border-bottom: 1px solid #eee; }
        input[type="text"] { padding: 10px; border: 1px solid #ddd; border-radius: 5px; width: 130px; text-align: center; font-family: monospace; }
        .btn-filtrar { background: #0a3d62; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }
        @media print { 
            .sidebar, .no-print, .btn-filtrar, form { display: none !important; }
            .content { padding: 0; }
            .admin-layout { display: block; }
        }
    </style>
</head>
<body>

<div class="admin-layout">
    <div class="sidebar no-print">
        <h3 style="text-align: center;">Menu Admin</h3><hr><br>
        <a href="dashboard.php">📊 Dashboard</a>
        <a href="gerenciar_apostilas.php">📚 Gerenciar Apostilas</a>
        <a href="vendas.php">💰 Vendas Realizadas</a>
        <a href="financeiro.php" style="background: #3c6382;">📉 Relatório Financeiro</a>
        <br><hr><br>
        <a href="../logout.php" style="color: #ff7675;">🚪 Sair</a>
    </div>

    <div class="content">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h1 style="color: #0a3d62; margin: 0;">Relatório de Vendas</h1>
            <button type="button" class="btn-filtrar" style="background: #27ae60;" onclick="window.print()">🖨️ Gerar PDF</button>
        </div>

        <div class="card-financeiro no-print">
            <form method="GET" style="display: flex; gap: 15px; align-items: flex-end;">
                <div>
                    <label style="font-size: 11px; font-weight: bold; color: #666;">DE (dd/mm/aaaa):</label><br>
                    <input type="text" name="data_inicio" class="input-data" 
                           placeholder="00/00/0000" maxlength="10" autocomplete="off"
                           value="<?php echo $data_inicio_exibir; ?>">
                </div>
                <div>
                    <label style="font-size: 11px; font-weight: bold; color: #666;">ATÉ (dd/mm/aaaa):</label><br>
                    <input type="text" name="data_fim" class="input-data" 
                           placeholder="00/00/0000" maxlength="10" autocomplete="off"
                           value="<?php echo $data_fim_exibir; ?>">
                </div>
                <button type="submit" class="btn-filtrar">Filtrar</button>
            </form>
        </div>

        <div class="grid-resumo">
            <div class="card-financeiro" style="border-top: 4px solid #27ae60;">
                <h4 style="margin: 0;">Faturamento Bruto</h4>
                <h2 style="color: #27ae60;">R$ <?php echo number_format($res_geral['bruto'] ?? 0, 2, ',', '.'); ?></h2>
            </div>
            <div class="card-financeiro" style="border-top: 4px solid #0a3d62;">
                <h4 style="margin: 0;">Total de Vendas</h4>
                <h2><?php echo $res_geral['qtd']; ?> aprovadas</h2>
            </div>
        </div>

        <div class="card-financeiro">
            <h3>Detalhamento por Apostila</h3>
            <table>
                <thead>
                    <tr>
                        <th>Título</th>
                        <th style="text-align: center;">Vendas</th>
                        <th style="text-align: right;">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($vendas_tipo as $v): ?>
                    <tr>
                        <td><strong><?php echo $v['titulo']; ?></strong></td>
                        <td align="center"><?php echo $v['total_vendas']; ?></td>
                        <td align="right">R$ <?php echo number_format($v['subtotal'], 2, ',', '.'); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
// MÁSCARA E VALIDAÇÃO DE DATA RIGOROSA
document.querySelectorAll('.input-data').forEach(input => {
    input.addEventListener('input', function(e) {
        let v = e.target.value.replace(/\D/g, ""); // Remove tudo que não é número
        
        // Bloqueia o primeiro dígito do dia se for maior que 3
        if (v.length >= 1 && parseInt(v[0]) > 3) v = "";
        
        // Valida o segundo dígito do dia (não deixa passar de 31)
        if (v.length >= 2) {
            let dia = parseInt(v.substring(0, 2));
            if (dia > 31 || dia === 0) v = v[0];
        }

        // Valida o primeiro dígito do mês (não deixa ser maior que 1)
        if (v.length >= 3 && parseInt(v[2]) > 1) v = v.substring(0, 2);

        // Valida o mês completo (não deixa passar de 12)
        if (v.length >= 4) {
            let mes = parseInt(v.substring(2, 4));
            if (mes > 12 || mes === 0) v = v.substring(0, 3);
        }

        // Aplica a máscara visual 00/00/0000
        if (v.length > 2 && v.length <= 4) {
            v = v.substring(0, 2) + "/" + v.substring(2);
        } else if (v.length > 4) {
            v = v.substring(0, 2) + "/" + v.substring(2, 4) + "/" + v.substring(4, 8);
        }
        
        e.target.value = v;
    });

    // Impede teclas que não sejam números
    input.addEventListener('keypress', function(e) {
        if (!/[0-9]/.test(e.key)) e.preventDefault();
    });
});
</script>

</body>
</html>