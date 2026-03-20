<?php
require_once 'includes/config.php';

// 1. Verifica se o usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    die("Você precisa estar logado para baixar o material.");
}

$usuario_id  = $_SESSION['usuario_id'];
$apostila_id = $_GET['id'] ?? 0;

// 2. VERIFICAÇÃO DE SEGURANÇA: O usuário pagou por esta apostila?
$sql = "SELECT p.status FROM pedidos p 
        INNER JOIN itens_pedido ip ON p.id = ip.pedido_id 
        WHERE p.usuario_id = :user 
        AND ip.apostila_id = :apo 
        AND p.status = 'pago' 
        LIMIT 1";

$stmt = $pdo->prepare($sql);
$stmt->execute([':user' => $usuario_id, ':apo' => $apostila_id]);
$pedido = $stmt->fetch();

if (!$pedido) {
    die("Acesso negado. O pagamento desta apostila ainda não foi confirmado.");
}

// 3. Busca o nome do arquivo PDF no banco
$sqlFile = "SELECT arquivo_pdf, titulo FROM apostilas WHERE id = :id LIMIT 1";
$stmtFile = $pdo->prepare($sqlFile);
$stmtFile->execute([':id' => $apostila_id]);
$apostila = $stmtFile->fetch();

$caminho_arquivo = "uploads/pdfs/" . $apostila['arquivo_pdf'];

// 4. Verifica se o arquivo existe fisicamente na pasta
if (file_exists($caminho_arquivo)) {
    
    // Força o navegador a fazer o download em vez de apenas abrir
    header('Content-Description: File Transfer');
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="' . $apostila['titulo'] . '.pdf"');
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    header('Content-Length: ' . filesize($caminho_arquivo));
    
    // Lê o arquivo e envia para o usuário
    readfile($caminho_arquivo);

    // Registra que o download foi feito (para o seu gráfico da dashboard)
    $sqlLog = "INSERT INTO downloads (usuario_id, apostila_id) VALUES (:u, :a)";
    $stmtLog = $pdo->prepare($sqlLog);
    $stmtLog->execute([':u' => $usuario_id, ':a' => $apostila_id]);

    exit;
} else {
    die("Erro: O arquivo não foi encontrado no servidor. Entre em contato com o suporte.");
}