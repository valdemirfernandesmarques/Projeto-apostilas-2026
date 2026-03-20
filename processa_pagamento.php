<?php
require_once 'includes/config.php';

// 1. Segurança: Verifica se o usuário está logado e se os dados vieram via POST
if (!isset($_SESSION['usuario_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$usuario_id  = $_SESSION['usuario_id'];
$apostila_id = $_POST['apostila_id'];
$metodo      = $_POST['metodo'];
$valor_total = $_POST['valor_total'];

try {
    // Começa uma transação no banco (ou grava tudo ou não grava nada)
    $pdo->beginTransaction();

    // 2. Criar o registro na tabela de PEDIDOS
    $sqlPedido = "INSERT INTO pedidos (usuario_id, valor_total, status) VALUES (:user, :valor, 'pendente')";
    $stmtPedido = $pdo->prepare($sqlPedido);
    $stmtPedido->execute([
        ':user'  => $usuario_id,
        ':valor' => $valor_total
    ]);
    
    $pedido_id = $pdo->lastInsertId();

    // 3. Criar o registro na tabela de ITENS_PEDIDO
    $sqlItem = "INSERT INTO itens_pedido (pedido_id, apostila_id, preco) VALUES (:ped, :apo, :preco)";
    $stmtItem = $pdo->prepare($sqlItem);
    $stmtItem->execute([
        ':ped'   => $pedido_id,
        ':apo'   => $apostila_id,
        ':preco' => $valor_total
    ]);

    // 4. Criar o registro na tabela de PAGAMENTOS
    $sqlPag = "INSERT INTO pagamentos (pedido_id, metodo, valor, status) VALUES (:ped, :met, :val, 'pendente')";
    $stmtPag = $pdo->prepare($sqlPag);
    $stmtPag->execute([
        ':ped' => $pedido_id,
        ':met' => $metodo,
        ':val' => $valor_total
    ]);

    $pdo->commit();

    /**
     * 🔔 NOTIFICAÇÃO E INTEGRAÇÃO 
     * Aqui o sistema enviaria os dados para o Mercado Pago/PagSeguro.
     * Como você está em ambiente local (Wamp), vamos simular a finalização 
     * e redirecionar para uma página de "Aguardando Pagamento".
     */

    // Simulação de aviso por e-mail (Isso funcionará quando o site estiver online)
    // mail("admin@apostilas2026.com", "Novo Pedido #$pedido_id", "Alguém iniciou uma compra de R$ $valor_total");

    header("Location: status_pagamento.php?pedido=$pedido_id&metodo=$metodo");
    exit;

} catch (Exception $e) {
    $pdo->rollBack();
    die("Erro ao processar pedido: " . $e->getMessage());
}
