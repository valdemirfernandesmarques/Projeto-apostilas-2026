<?php
require_once '../includes/config.php';
require_once 'admin_check.php';

// 1. Lógica para Aprovação Manual (AGORA COM FINANCEIRO AUTOMÁTICO)
if (isset($_GET['confirmar_id'])) {
    $id_pedido = $_GET['confirmar_id'];
    try {
        $pdo->beginTransaction();

        // A) Atualiza o status do pedido para 'pago'
        $pdo->prepare("UPDATE pedidos SET status = 'pago' WHERE id = :id")->execute([':id' => $id_pedido]);

        // B) Atualiza o status do pagamento para 'aprovado'
        $pdo->prepare("UPDATE pagamentos SET status = 'aprovado', data_pagamento = NOW() WHERE pedido_id = :id")
            ->execute([':id' => $id_pedido]);

        // C) BUSCA DADOS DO COMPRADOR E DO PRODUTO PARA GERAR O TOKEN
        $sqlBusca = "SELECT p.usuario_id, ip.apostila_id, p.valor_total 
                     FROM pedidos p 
                     INNER JOIN itens_pedido ip ON p.id = ip.pedido_id 
                     WHERE p.id = :id";
        $stmtBusca = $pdo->prepare($sqlBusca);
        $stmtBusca->execute([':id' => $id_pedido]);
        $dados = $stmtBusca->fetch(PDO::FETCH_ASSOC);

        if ($dados) {
            // D) GERA O TOKEN ÚNICO
            $token = bin2hex(random_bytes(16));
            $expiracao = date('Y-m-d H:i:s', strtotime('+48 hours'));

            $pdo->prepare("INSERT INTO tokens_download (usuario_id, apostila_id, token, expiracao) 
                           VALUES (:user, :apo, :token, :exp)")
                ->execute([
                    ':user'  => $dados['usuario_id'],
                    ':apo'   => $dados['apostila_id'],
                    ':token' => $token,
                    ':exp'   => $expiracao
                ]);

            // E) ATUALIZA A TABELA relatorio_financeiro
            $hoje = date('Y-m-d');
            $valor = $dados['valor_total'];
            
            $sqlFinanceiro = "INSERT INTO relatorio_financeiro (data_referencia, total_vendas, total_pedidos) 
                              VALUES (:data, :valor, 1)
                              ON DUPLICATE KEY UPDATE 
                              total_vendas = total_vendas + :valor,
                              total_pedidos = total_pedidos + 1";
            
            $pdo->prepare($sqlFinanceiro)->execute([
                ':data'  => $hoje,
                ':valor' => $valor
            ]);
        }
        
        $pdo->commit();
        header("Location: vendas.php?sucesso=1");
        exit;
    } catch (Exception $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        die("Erro ao aprovar: " . $e->getMessage());
    }
}

// 2. DEFINIR VARIÁVEIS DE DATA COM VALIDAÇÃO RIGOROSA
$data_inicio = $_GET['data_inicio'] ?? date('d/m/Y');
$data_fim    = $_GET['data_fim'] ?? date('d/m/Y');

function br_para_sql($data) {
    $partes = explode('/', $data);
    if (count($partes) == 3) {
        $d = (int)$partes[0];
        $m = (int)$partes[1];
        $y = (int)$partes[2];
        // Verifica se a data é válida (Ex: evita mês 13 ou dia 32)
        if (checkdate($m, $d, $y)) {
            return sprintf('%04d-%02d-%02d', $y, $m, $d);
        }
    }
    return date('Y-m-d');
}

$inicio_sql = br_para_sql($data_inicio);
$fim_sql    = br_para_sql($data_fim);

// 3. CONSULTA COM FILTRO DE DATA
$sql = "SELECT p.*, u.nome as cliente, u.email, pag.metodo 
        FROM pedidos p 
        INNER JOIN usuarios u ON p.usuario_id = u.id 
        LEFT JOIN pagamentos pag ON p.id = pag.pedido_id
        WHERE p.data_pedido BETWEEN :inicio AND :fim
        ORDER BY p.data_pedido DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute([':inicio' => $inicio_sql . ' 00:00:00', ':fim' => $fim_sql . ' 23:59:59']);
$vendas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Vendas - Administração</title>
    <link rel="stylesheet" href="../assets/style.css">
    <style>
        .admin-layout { display: flex; min-height: 100vh; }
        .sidebar { width: 250px; background: #0a3d62; color: white; padding: 20px; position: sticky; top: 0; height: 100vh; }
        .sidebar a { color: white; display: block; padding: 12px; text-decoration: none; margin-bottom: 5px; border-radius: 5px; transition: 0.3s; }
        .sidebar a:hover { background: #3c6382; }
        .content { flex: 1; padding: 30px; background: #f5f6fa; }
        .card-busca { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; font-size: 14px; }
        th { background: #0a3d62; color: white; }
        .status-pago { background: #d4edda; color: #155724; padding: 4px 10px; border-radius: 10px; font-size: 11px; font-weight: bold; }
        .status-pendente { background: #fff3cd; color: #856404; padding: 4px 10px; border-radius: 10px; font-size: 11px; font-weight: bold; }
        .btn-aprovar { background: #27ae60; color: white; padding: 6px 10px; text-decoration: none; border-radius: 5px; font-size: 12px; font-weight: bold; }
        input[type="text"] { padding: 8px; border: 1px solid #ddd; border-radius: 5px; width: 120px; text-align: center; font-family: monospace; }
        .btn-buscar { background: #0a3d62; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }
    </style>
</head>
<body>

<div class="admin-layout">
    <div class="sidebar">
        <h3>Menu Admin</h3><hr><br>
        <a href="dashboard.php">📊 Dashboard</a>
        <a href="gerenciar_apostilas.php">📚 Gerenciar Apostilas</a>
        <a href="vendas.php" style="background: #3c6382;">💰 Vendas Realizadas</a>
        <a href="financeiro.php">📉 Relatório Financeiro</a>
        <br><hr><br>
        <a href="../logout.php" style="color: #ff7675;">🚪 Sair</a>
    </div>

    <div class="content">
        <h1>💰 Controle de Vendas</h1>
        
        <div class="card-busca">
            <form method="GET" style="display: flex; gap: 15px; align-items: flex-end;">
                <div>
                    <label style="font-size: 11px; font-weight: bold; color: #666;">DATA INÍCIO:</label><br>
                    <input type="text" name="data_inicio" class="js-input-data" 
                           placeholder="dd/mm/aaaa" value="<?php echo $data_inicio; ?>" 
                           maxlength="10" autocomplete="off">
                </div>
                <div>
                    <label style="font-size: 11px; font-weight: bold; color: #666;">DATA FIM:</label><br>
                    <input type="text" name="data_fim" class="js-input-data" 
                           placeholder="dd/mm/aaaa" value="<?php echo $data_fim; ?>" 
                           maxlength="10" autocomplete="off">
                </div>
                <button type="submit" class="btn-buscar">🔍 Filtrar Vendas</button>
            </form>
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Cliente</th>
                    <th>Valor</th>
                    <th>Método</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($vendas)): ?>
                    <tr><td colspan="6" align="center">Nenhuma venda encontrada neste período.</td></tr>
                <?php endif; ?>

                <?php foreach ($vendas as $v): ?>
                <tr>
                    <td>#<?php echo $v['id']; ?></td>
                    <td><strong><?php echo htmlspecialchars($v['cliente']); ?></strong><br>
                        <small style="color: #999;"><?php echo htmlspecialchars($v['email']); ?></small>
                    </td>
                    <td>R$ <?php echo number_format($v['valor_total'], 2, ',', '.'); ?></td>
                    <td><span style="text-transform: uppercase; font-size: 10px;"><?php echo $v['metodo'] ?? '---'; ?></span></td>
                    <td>
                        <span class="status-<?php echo $v['status']; ?>">
                            <?php echo ($v['status'] == 'pago') ? 'APROVADO' : 'PENDENTE'; ?>
                        </span>
                    </td>
                    <td>
                        <?php if($v['status'] == 'pendente'): ?>
                            <a href="vendas.php?confirmar_id=<?php echo $v['id']; ?>" 
                               class="btn-aprovar" onclick="return confirm('Deseja aprovar este pagamento manualmente?')">Aprovar</a>
                        <?php else: ?>
                            <span style="color: #27ae60; font-weight: bold;">✅ Concluído</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
// MÁSCARA E VALIDAÇÃO DE DATA (Bloqueia meses > 12 e dias > 31)
document.querySelectorAll('.js-input-data').forEach(input => {
    input.addEventListener('input', function(e) {
        let v = e.target.value.replace(/\D/g, ""); 
        
        // Valida primeiro dígito do dia
        if (v.length >= 1 && parseInt(v[0]) > 3) v = "";
        
        // Valida dia completo (máx 31)
        if (v.length >= 2) {
            let dia = parseInt(v.substring(0, 2));
            if (dia > 31 || dia === 0) v = v[0];
        }

        // Valida primeiro dígito do mês
        if (v.length >= 3 && parseInt(v[2]) > 1) v = v.substring(0, 2);

        // Valida mês completo (máx 12)
        if (v.length >= 4) {
            let mes = parseInt(v.substring(2, 4));
            if (mes > 12 || mes === 0) v = v.substring(0, 3);
        }

        // Formata com barras
        if (v.length > 2 && v.length <= 4) {
            v = v.substring(0, 2) + "/" + v.substring(2);
        } else if (v.length > 4) {
            v = v.substring(0, 2) + "/" + v.substring(2, 4) + "/" + v.substring(4, 8);
        }
        
        e.target.value = v;
    });

    input.addEventListener('keypress', function(e) {
        if (!/[0-9]/.test(e.key)) e.preventDefault();
    });
});
</script>

</body>
</html>