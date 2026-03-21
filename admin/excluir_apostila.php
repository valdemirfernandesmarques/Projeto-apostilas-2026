<?php
require_once '../includes/config.php';
require_once 'admin_check.php';

// Verifica se o ID foi passado na URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    try {
        // 1. BUSCA OS NOMES DOS ARQUIVOS ANTES DE DELETAR DO BANCO
        $stmt = $pdo->prepare("SELECT imagem, arquivo_pdf FROM apostilas WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $apostila = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($apostila) {
            // 2. CAMINHO DOS ARQUIVOS NO COMPUTADOR
            $caminho_imagem = "../uploads/capas/" . $apostila['imagem'];
            $caminho_pdf    = "../uploads/pdfs/" . $apostila['arquivo_pdf'];

            // 3. APAGA OS ARQUIVOS FÍSICOS DA PASTA (Para não ocupar espaço à toa)
            if (file_exists($caminho_imagem)) {
                unlink($caminho_imagem);
            }
            if (file_exists($caminho_pdf)) {
                unlink($caminho_pdf);
            }

            // 4. DELETA O REGISTRO DO BANCO DE DADOS
            $sql = "DELETE FROM apostilas WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':id' => $id]);

            // Redireciona com mensagem de sucesso
            header("Location: gerenciar_apostilas.php?excluido=1");
            exit;
        } else {
            die("Apostila não encontrada.");
        }

    } catch (PDOException $e) {
        die("Erro ao excluir: " . $e->getMessage());
    }
} else {
    header("Location: gerenciar_apostilas.php");
    exit;
}