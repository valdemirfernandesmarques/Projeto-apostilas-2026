<?php
require_once 'includes/config.php';

// 1. Verifica se o usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    die("Você precisa estar logado para baixar o material.");
}

$usuario_id  = $_SESSION['usuario_id'];
$apostila_id = $_GET['id'] ?? 0;

// 2. VERIFICAÇÃO DE SEGURANÇA E BUSCA DO PEDIDO: 
// O usuário pagou por esta apostila? Se sim, pegamos o ID do pedido para o log.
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

// 3. Busca o nome do arquivo PDF no banco
$sqlFile = "SELECT arquivo_pdf, titulo FROM apostilas WHERE id = :id LIMIT 1";
$stmtFile = $pdo->prepare($sqlFile);
$stmtFile->execute([':id' => $apostila_id]);
$apostila = $stmtFile->fetch(PDO::FETCH_ASSOC);

if (!$apostila) {
    die("Erro: Material não encontrado no sistema.");
}

$caminho_arquivo = "uploads/pdfs/" . $apostila['arquivo_pdf'];

// 4. Verifica se o arquivo existe fisicamente na pasta
if (file_exists($caminho_arquivo)) {
    
    // REGISTRO DE LOG (Antes de iniciar o download para não dar conflito de Header)
    // Agora enviamos o pedido_id que sua tabela exige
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
        // Log de erro silencioso para não interromper o download do cliente
    }

    // 5. Configuração de Headers para Forçar o Download
    header('Content-Description: File Transfer');
    header('Content-Type: application/pdf');
    // Sanitiza o título para o nome do arquivo não ter caracteres estranhos
    $nome_arquivo_limpo = str_replace([' ', '/', '\\'], '_', $apostila['titulo']);
    header('Content-Disposition: attachment; filename="' . $nome_arquivo_limpo . '.pdf"');
    header('Content-Transfer-Encoding: binary');
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    header('Content-Length: ' . filesize($caminho_arquivo));
    
    // Limpa o buffer de saída para evitar arquivos corrompidos
    ob_clean();
    flush();
    
    // Lê o arquivo e envia para o navegador do usuário
    readfile($caminho_arquivo);
    exit;

} else {
    die("Erro crítico: O arquivo físico não foi encontrado no servidor. Por favor, contate o suporte informando o erro.");
}