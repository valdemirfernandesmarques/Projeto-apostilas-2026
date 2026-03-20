<?php
require_once 'includes/config.php';

/**
 * ESTE É O ARQUIVO DE WEBHOOK (NOTIFICAÇÃO AUTOMÁTICA)
 * No ambiente real, o Mercado Pago ou PagSeguro envia um POST para cá.
 */

// 1. Recebe os dados da plataforma de pagamento (exemplo simplificado)
// No futuro, aqui virá o ID da transação que o Gateway enviar
if ($_SERVER['REQUEST_METHOD'] == 'POST' || isset($_GET['id_transacao'])) {

    // Simulando o recebimento do ID do pedido e o status de aprovação
    // No ambiente real, usaríamos a SDK da plataforma para validar o status
    $id_pedido = $_POST['id_pedido'] ?? $_GET['id_pedido']; 
    $status_recebido = 'pago'; // Supondo que a plataforma avisou que foi PAGO

    if ($status_recebido == 'pago') {
        
        try {
            $pdo->beginTransaction();

            // 2. BUSCA O PEDIDO NO BANCO PARA SABER QUAL APOSTILA FOI VENDIDA
            $stmt = $pdo->prepare("SELECT ip.apostila_id, p.status FROM pedidos p 
                                   INNER JOIN itens_pedido ip ON p.id = ip.pedido_id 
                                   WHERE p.id = :id LIMIT 1");
            $stmt->execute([':id' => $id_pedido]);
            $dados = $stmt->fetch(PDO::FETCH_ASSOC);

            // Só processa se o pedido ainda estiver 'pendente' (Evita duplicidade)
            if ($dados && $dados['status'] == 'pendente') {
                $id_apostila = $dados['apostila_id'];

                // 3. ATUALIZA O STATUS DO PEDIDO PARA 'PAGO' (Libera o Download)
                $pdo->prepare("UPDATE pedidos SET status = 'pago' WHERE id = :id")
                    ->execute([':id' => $id_pedido]);

                $pdo->prepare("UPDATE pagamentos SET status = 'aprovado', data_pagamento = NOW() WHERE pedido_id = :id")
                    ->execute([':id' => $id_pedido]);

                // 4. BAIXA NO ESTOQUE (Lógica essencial que você pediu)
                $pdo->prepare("UPDATE apostilas SET estoque = estoque - 1 WHERE id = :id AND estoque > 0")
                    ->execute([':id' => $id_apostila]);

                // 5. REGISTRA A MOVIMENTAÇÃO DE ESTOQUE (Para seu relatório)
                $pdo->prepare("INSERT INTO movimentacao_estoque (apostila_id, tipo, quantidade) VALUES (:a, 'saida', 1)")
                    ->execute([':a' => $id_apostila]);

                // 6. ATUALIZA O RELATÓRIO FINANCEIRO DA DASHBOARD
                $hoje = date('Y-m-d');
                $pdo->prepare("INSERT INTO relatorio_financeiro (data_referencia, total_vendas, total_pedidos) 
                               VALUES (:d, (SELECT valor_total FROM pedidos WHERE id = :id), 1)
                               ON DUPLICATE KEY UPDATE 
                               total_vendas = total_vendas + (SELECT valor_total FROM pedidos WHERE id = :id),
                               total_pedidos = total_pedidos + 1")
                    ->execute([':d' => $hoje, ':id' => $id_pedido]);

                $pdo->commit();
                
                // Responde ao servidor de pagamento que recebemos o aviso com sucesso
                http_response_code(200);
                echo "Pagamento processado e download liberado!";
                
            } else {
                $pdo->rollBack();
            }

        } catch (Exception $e) {
            $pdo->rollBack();
            error_log("Erro no Webhook: " . $e->getMessage());
            http_response_code(500);
        }
    }
} else {
    // Se alguém tentar acessar direto pelo navegador sem dados
    echo "Aguardando notificações do gateway de pagamento...";
}
?>