<?php
require_once '../includes/config.php';
require_once 'admin_check.php';

// --- LÓGICA PARA CADASTRAR NOVA APOSTILA ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cadastrar'])) {
    $titulo    = $_POST['titulo'];
    $descricao = $_POST['descricao'];
    $preco     = $_POST['preco'];
    $estoque   = $_POST['estoque'];

    // Caminhos das pastas
    $pasta_capas = "../uploads/capas/";
    $pasta_pdfs  = "../uploads/pdfs/";

    // Criar as pastas automaticamente se não existirem (Garante que o erro suma)
    if (!is_dir($pasta_capas)) mkdir($pasta_capas, 0777, true);
    if (!is_dir($pasta_pdfs))  mkdir($pasta_pdfs, 0777, true);

    // Tratamento de Upload da Imagem
    $novo_nome_img = "";
    if ($_FILES['imagem']['tmp_name']) {
        $ext_imagem  = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
        $novo_nome_img = uniqid() . "." . $ext_imagem;
        move_uploaded_file($_FILES['imagem']['tmp_name'], $pasta_capas . $novo_nome_img);
    }

    // Tratamento de Upload do PDF
    $novo_nome_pdf = "";
    if ($_FILES['pdf']['tmp_name']) {
        $novo_nome_pdf = "pdf_" . uniqid() . ".pdf";
        move_uploaded_file($_FILES['pdf']['tmp_name'], $pasta_pdfs . $novo_nome_pdf);
    }

    // Insere no Banco de Dados
    try {
        $sql = "INSERT INTO apostilas (titulo, descricao, preco, estoque, imagem, arquivo_pdf) 
                VALUES (:t, :d, :p, :e, :img, :pdf)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':t' => $titulo, 
            ':d' => $descricao, 
            ':p' => $preco, 
            ':e' => $estoque, 
            ':img' => $novo_nome_img, 
            ':pdf' => $novo_nome_pdf
        ]);

        header("Location: gerenciar_apostilas.php?sucesso=1");
        exit;
    } catch (PDOException $e) {
        die("Erro ao salvar no banco: " . $e->getMessage());
    }
}

// Busca apostilas já cadastradas para a tabela
$apostilas = $pdo->query("SELECT * FROM apostilas ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerenciar Apostilas - Admin</title>
    <link rel="stylesheet" href="../assets/style.css">
    <style>
        .admin-layout { display: flex; min-height: 100vh; }
        .sidebar { width: 250px; background: #0a3d62; color: white; padding: 20px; }
        .sidebar a { color: white; display: block; padding: 10px; text-decoration: none; margin-bottom: 5px; border-radius: 5px; }
        .content { flex: 1; padding: 30px; background: #f5f6fa; }
        .form-cadastro { background: white; padding: 25px; border-radius: 10px; margin-bottom: 40px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        input, textarea { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 10px; overflow: hidden; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #0a3d62; color: white; }
        .btn-excluir { color: #d63031; text-decoration: none; font-weight: bold; font-size: 13px; }
    </style>
</head>
<body>

<div class="admin-layout">
    <div class="sidebar">
        <h3>Menu Admin</h3><hr><br>
        <a href="dashboard.php">📊 Dashboard</a>
        <a href="gerenciar_apostilas.php" style="background: #27ae60;">📚 Gerenciar Apostilas</a>
        <a href="vendas.php">💰 Vendas Realizadas</a>
        <a href="../logout.php">🚪 Sair</a>
    </div>

    <div class="content">
        <?php if(isset($_GET['sucesso'])): ?>
            <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                ✅ Apostila cadastrada com sucesso e arquivos salvos!
            </div>
        <?php endif; ?>

        <h1 style="color: #0a3d62;">Gerenciar Apostilas</h1>
        
        <div class="form-cadastro">
            <h3>Cadastrar Nova Apostila</h3>
            <form method="POST" enctype="multipart/form-data">
                <input type="text" name="titulo" placeholder="Título da Apostila" required>
                <textarea name="descricao" placeholder="Descrição completa..." rows="3" required></textarea>
                
                <div style="display: flex; gap: 20px;">
                    <input type="number" name="preco" step="0.01" placeholder="Preço (Ex: 29.90)" required>
                    <input type="number" name="estoque" placeholder="Qtd em Estoque" required>
                </div>
                
                <div style="margin: 10px 0;">
                    <label>Capa da Apostila (Imagem):</label>
                    <input type="file" name="imagem" accept="image/*" required>
                </div>

                <div style="margin: 10px 0;">
                    <label>Arquivo da Apostila (PDF):</label>
                    <input type="file" name="pdf" accept="application/pdf" required>
                </div>

                <button type="submit" name="cadastrar" class="btn" style="width: 100%; margin-top: 10px;">🚀 Publicar no Site</button>
            </form>
        </div>

        <h3>Apostilas Ativas</h3>
        <table>
            <thead>
                <tr>
                    <th>Capa</th>
                    <th>Título</th>
                    <th>Preço</th>
                    <th>Estoque</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($apostilas as $a): ?>
                <tr>
                    <td><img src="../uploads/capas/<?php echo $a['imagem']; ?>" width="50" style="border-radius: 5px;"></td>
                    <td><?php echo $a['titulo']; ?></td>
                    <td>R$ <?php echo number_format($a['preco'], 2, ',', '.'); ?></td>
                    <td><?php echo $a['estoque']; ?></td>
                    <td>
                        <a href="excluir_apostila.php?id=<?php echo $a['id']; ?>" class="btn-excluir" onclick="return confirm('Tem certeza?')">Excluir</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>