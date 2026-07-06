<?php
require_once 'includes/config.php';

// 1. Verifica se o usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    die("Você precisa estar logado para baixar o material.");
}

$usuario_id  = $_SESSION['usuario_id'];
$apostila_id = $_GET['id'] ?? 0;

// 2. VERIFICAÇÃO DE SEGURANÇA E BUSCA DO PEDIDO
$sql = "SELECT p.id as pedido_id, p.status 
        FROM pedidos p 
        INNER JOIN itens_pedido ip ON p.id = ip.pedido_id 
        WHERE p.usuario_id = :user 
        AND ip.apostila_id = :apo 
        AND p.status = 'pago' 
        LIMIT 1";

$stmt = $pdo->prepare($sql);
$stmt->execute([':user' => $usuario_id, ':apo' => $apostila_id]);
$pedido = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$pedido) {
    die("Acesso negado. O pagamento desta apostila ainda não foi confirmado ou você não possui permissão.");
}

// 3. Busca o nome do arquivo no banco (pode ser .pdf ou .zip)
$sqlFile = "SELECT arquivo_pdf, titulo FROM apostilas WHERE id = :id LIMIT 1";
$stmtFile = $pdo->prepare($sqlFile);
$stmtFile->execute([':id' => $apostila_id]);
$apostila = $stmtFile->fetch(PDO::FETCH_ASSOC);

if (!$apostila) {
    die("Erro: Material não encontrado no sistema.");
}

$nome_arquivo_db = $apostila['arquivo_pdf'];
$caminho_arquivo = "uploads/pdfs/" . $nome_arquivo_db;

// 4. Verifica se o arquivo existe fisicamente na pasta
if (file_exists($caminho_arquivo)) {
    
    // REGISTRO DE LOG
    try {
        $sqlLog = "INSERT INTO downloads (usuario_id, apostila_id, pedido_id, data_download) 
                   VALUES (:u, :a, :p, NOW())";
        $stmtLog = $pdo->prepare($sqlLog);
        $stmtLog->execute([
            ':u' => $usuario_id, 
            ':a' => $apostila_id,
            ':p' => $pedido['pedido_id']
        ]);
    } catch (PDOException $e) {
        // Erro silencioso
    }

    // 5. LÓGICA INTELIGENTE DE EXTENSÃO
    $extensao = strtolower(pathinfo($nome_arquivo_db, PATHINFO_EXTENSION));
    
    // Limpa qualquer saída anterior para evitar corromper o arquivo
    if (ob_get_level()) ob_end_clean();

    header('Content-Description: File Transfer');
    
    // Define o tipo de conteúdo dinamicamente
    if ($extensao === 'zip') {
        header('Content-Type: application/zip');
    } else {
        header('Content-Type: application/pdf');
    }

    // Sanitiza o título para o nome do arquivo baixado
    $nome_exibicao = str_replace([' ', '/', '\\'], '_', $apostila['titulo']);
    
    // Força o download com a extensão correta (.pdf ou .zip)
    header('Content-Disposition: attachment; filename="' . $nome_exibicao . '.' . $extensao . '"');
    header('Content-Transfer-Encoding: binary');
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    header('Content-Length: ' . filesize($caminho_arquivo));
    
    // Lê o arquivo e envia
    readfile($caminho_arquivo);
    exit;

} else {
    die("Erro crítico: O arquivo físico não foi encontrado no servidor.");
}