<?php
require_once 'includes/config.php';

/**
 * WEBHOOK - PROCESSAMENTO AUTOMÁTICO DE PAGAMENTOS
 * Este arquivo interliga o Mercado Pago ao seu Banco de Dados.
 */

if ($_SERVER['REQUEST_METHOD'] == 'POST' || isset($_GET['id_transacao'])) {

    // No futuro, aqui você integrará com a API/SDK do Mercado Pago
    $id_pedido = $_POST['id_pedido'] ?? $_GET['id_pedido']; 
    $status_recebido = 'pago'; // Simulação de retorno de sucesso do Gateway

    if ($status_recebido == 'pago' && !empty($id_pedido)) {
        
        try {
            $pdo->beginTransaction();

            // 1. BUSCA DADOS DO PEDIDO (Apostila, Usuário e Valor)
            $stmt = $pdo->prepare("SELECT ip.apostila_id, p.usuario_id, p.valor_total, p.status 
                                   FROM pedidos p 
                                   INNER JOIN itens_pedido ip ON p.id = ip.pedido_id 
                                   WHERE p.id = :id LIMIT 1");
            $stmt->execute([':id' => $id_pedido]);
            $dados = $stmt->fetch(PDO::FETCH_ASSOC);

            // Só processa se o pedido estiver 'pendente' (segurança contra duplicidade)
            if ($dados && $dados['status'] == 'pendente') {
                $id_apostila = $dados['apostila_id'];
                $usuario_id  = $dados['usuario_id'];
                $valor_venda = $dados['valor_total'];

                // 2. ATUALIZA STATUS DO PEDIDO E DO PAGAMENTO
                $pdo->prepare("UPDATE pedidos SET status = 'pago' WHERE id = :id")
                    ->execute([':id' => $id_pedido]);

                $pdo->prepare("UPDATE pagamentos SET status = 'aprovado', data_pagamento = NOW() WHERE pedido_id = :id")
                    ->execute([':id' => $id_pedido]);

                // 3. GERA O TOKEN DE DOWNLOAD (Liberação imediata)
                $token = bin2hex(random_bytes(16));
                $expiracao = date('Y-m-d H:i:s', strtotime('+48 hours'));

                $pdo->prepare("INSERT INTO tokens_download (usuario_id, apostila_id, token, expiracao) 
                               VALUES (:user, :apo, :token, :exp)")
                    ->execute([
                        ':user'  => $usuario_id,
                        ':apo'   => $id_apostila,
                        ':token' => $token,
                        ':exp'   => $expiracao
                    ]);

                // 4. ATUALIZA O RELATÓRIO FINANCEIRO (Alimenta a sua tabela de lucros)
                $hoje = date('Y-m-d');
                $sqlFinanceiro = "INSERT INTO relatorio_financeiro (data_referencia, total_vendas, total_pedidos) 
                                  VALUES (:data, :valor, 1)
                                  ON DUPLICATE KEY UPDATE 
                                  total_vendas = total_vendas + :valor,
                                  total_pedidos = total_pedidos + 1";
                
                $pdo->prepare($sqlFinanceiro)->execute([
                    ':data'  => $hoje,
                    ':valor' => $valor_venda
                ]);

                // 5. ATUALIZA ESTOQUE
                $pdo->prepare("UPDATE apostilas SET estoque = estoque - 1 WHERE id = :id AND estoque > 0")
                    ->execute([':id' => $id_apostila]);

                // 6. REGISTRA MOVIMENTAÇÃO DE ESTOQUE
                $pdo->prepare("INSERT INTO movimentacao_estoque (apostila_id, tipo, quantidade) VALUES (:a, 'saida', 1)")
                    ->execute([':a' => $id_apostila]);

                $pdo->commit();
                
                http_response_code(200);
                echo "Sucesso: Pedido processado, estoque atualizado e financeiro alimentado!";
                
            } else {
                $pdo->rollBack();
                echo "Pedido ignorado: Já estava pago ou não foi encontrado.";
            }

        } catch (Exception $e) {
            if ($pdo->inTransaction()) { $pdo->rollBack(); }
            error_log("Erro Crítico no Webhook: " . $e->getMessage());
            http_response_code(500);
            echo "Erro interno ao processar notificação.";
        }
    }
} else {
    echo "Servidor de Notificações Ativo. Aguardando POST do Gateway.";
}
?>