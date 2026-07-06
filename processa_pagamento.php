<?php
require_once 'includes/config.php';

// 1. SEGURANÇA: Verifica login e método de envio
if (!isset($_SESSION['usuario_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$usuario_id  = $_SESSION['usuario_id'];
$apostila_id = $_POST['apostila_id'];
$valor_total = $_POST['valor_total'];

// 2. TRATAMENTO DO MÉTODO DE PAGAMENTO (Garante compatibilidade com Gráfico e ENUM)
$metodo_vido = isset($_POST['metodo']) ? strtolower(trim($_POST['metodo'])) : '';

if ($metodo_vido === 'pix') {
    $metodo_final = 'pix';
} elseif ($metodo_vido === 'boleto') {
    $metodo_final = 'boleto';
} elseif ($metodo_vido === 'debito') {
    $metodo_final = 'debito'; // Para o gráfico ficar VERMELHO
} else {
    // Se vier 'cartao', 'credito' ou vazio, grava 'credito' para o gráfico ficar AZUL
    $metodo_final = 'credito'; 
}

try {
    $pdo->beginTransaction();

    // 3. VERIFICAÇÃO DE ESTOQUE (Segurança contra venda duplicada)
    $stmtCheck = $pdo->prepare("SELECT estoque, titulo FROM apostilas WHERE id = :id FOR UPDATE");
    $stmtCheck->execute([':id' => $apostila_id]);
    $resEstoque = $stmtCheck->fetch(PDO::FETCH_ASSOC);

    if (!$resEstoque || $resEstoque['estoque'] <= 0) {
        $pdo->rollBack();
        echo "<script>alert('Produto esgotado!'); window.location.href='index.php';</script>";
        exit;
    }

    // 4. INSERE O PEDIDO PRINCIPAL
    $sqlPedido = "INSERT INTO pedidos (usuario_id, valor_total, status, data_pedido) 
                  VALUES (:user, :valor, 'pendente', NOW())";
    $stmtPedido = $pdo->prepare($sqlPedido);
    $stmtPedido->execute([
        ':user'  => $usuario_id, 
        ':valor' => $valor_total
    ]);
    $pedido_id = $pdo->lastInsertId();

    // 5. INSERE O ITEM DO PEDIDO
    $sqlItem = "INSERT INTO itens_pedido (pedido_id, apostila_id, quantidade, preco) 
                VALUES (:ped, :apo, 1, :preco)";
    $stmtItem = $pdo->prepare($sqlItem);
    $stmtItem->execute([
        ':ped'   => $pedido_id, 
        ':apo'   => $apostila_id, 
        ':preco' => $valor_total
    ]);

    // 6. INSERE O REGISTRO DE PAGAMENTO
    $sqlPag = "INSERT INTO pagamentos (pedido_id, metodo, valor, status) 
               VALUES (:ped, :met, :val, 'pendente')";
    $stmtPag = $pdo->prepare($sqlPag);
    $stmtPag->execute([
        ':ped' => $pedido_id, 
        ':met' => $metodo_final, 
        ':val' => $valor_total
    ]);

    // 7. ATUALIZA O ESTOQUE DA APOSTILA (Diminui 1 unidade)
    $sqlEstoque = "UPDATE apostilas SET estoque = estoque - 1 WHERE id = :id";
    $pdo->prepare($sqlEstoque)->execute([':id' => $apostila_id]);

    // 8. REGISTRA A MOVIMENTAÇÃO DE ESTOQUE (Para a tabela não ficar mais vazia!)
    $sqlMov = "INSERT INTO movimentacao_estoque (apostila_id, tipo, quantidade, data_movimento) 
               VALUES (:apo, 'saida', 1, NOW())";
    $stmtMov = $pdo->prepare($sqlMov);
    $stmtMov->execute([':apo' => $apostila_id]);

    $pdo->commit();

    // 9. REDIRECIONA PARA A PÁGINA DE STATUS
    header("Location: status_pagamento.php?pedido=$pedido_id&metodo=$metodo_final");
    exit;

} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log("Erro no processa_pagamento: " . $e->getMessage());
    die("Erro crítico ao processar seu pedido. Por favor, tente novamente.");
}
?>