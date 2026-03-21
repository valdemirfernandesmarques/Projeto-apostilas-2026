<?php
require_once 'includes/config.php';

if (!isset($_SESSION['usuario_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$usuario_id  = $_SESSION['usuario_id'];
$apostila_id = $_POST['apostila_id'];
$metodo      = $_POST['metodo'];
$valor_total = $_POST['valor_total'];

try {
    $pdo->beginTransaction();

    // 1. VERIFICAÇÃO DE ESTOQUE ANTES DE TUDO (Trava de Segurança)
    $stmtCheck = $pdo->prepare("SELECT estoque, titulo FROM apostilas WHERE id = :id FOR UPDATE");
    $stmtCheck->execute([':id' => $apostila_id]);
    $resEstoque = $stmtCheck->fetch(PDO::FETCH_ASSOC);

    if (!$resEstoque || $resEstoque['estoque'] <= 0) {
        $pdo->rollBack();
        die("<script>alert('Desculpe! O material " . $resEstoque['titulo'] . " acaba de esgotar.'); window.location.href='index.php';</script>");
    }

    // 2. Criar o Pedido
    $sqlPedido = "INSERT INTO pedidos (usuario_id, valor_total, status, data_pedido) VALUES (:user, :valor, 'pendente', NOW())";
    $stmtPedido = $pdo->prepare($sqlPedido);
    $stmtPedido->execute([':user' => $usuario_id, ':valor' => $valor_total]);
    $pedido_id = $pdo->lastInsertId();

    // 3. Criar o Item do Pedido (Incluindo a quantidade 1)
    $sqlItem = "INSERT INTO itens_pedido (pedido_id, apostila_id, quantidade, preco) VALUES (:ped, :apo, 1, :preco)";
    $stmtItem = $pdo->prepare($sqlItem);
    $stmtItem->execute([':ped' => $pedido_id, ':apo' => $apostila_id, ':preco' => $valor_total]);

    // 4. Criar o registro de Pagamento
    $sqlPag = "INSERT INTO pagamentos (pedido_id, metodo, valor, status) VALUES (:ped, :met, :val, 'pendente')";
    $stmtPag = $pdo->prepare($sqlPag);
    $stmtPag->execute([':ped' => $pedido_id, ':met' => $metodo, ':val' => $valor_total]);

    // 5. BAIXA NO ESTOQUE (Já reserva o produto para o cliente)
    $sqlBaixa = "UPDATE apostilas SET estoque = estoque - 1 WHERE id = :id";
    $pdo->prepare($sqlBaixa)->execute([':id' => $apostila_id]);

    $pdo->commit();

    header("Location: status_pagamento.php?pedido=$pedido_id&metodo=$metodo");
    exit;

} catch (Exception $e) {
    $pdo->rollBack();
    die("Erro ao processar: " . $e->getMessage());
}