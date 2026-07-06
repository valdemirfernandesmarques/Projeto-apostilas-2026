<?php
require_once '../includes/config.php';
require_once 'admin_check.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cadastrar'])) {
    $titulo    = $_POST['titulo'];
    $descricao = $_POST['descricao'];
    $preco     = $_POST['preco'];
    $estoque   = $_POST['estoque'];

    $pasta_arquivos = "../uploads/pdfs/";
    if (!is_dir($pasta_arquivos)) mkdir($pasta_arquivos, 0777, true);

    // 1. Upload da Capa (Imagem)
    $nome_capa = "";
    if ($_FILES['imagem']['tmp_name']) {
        $ext_img = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
        $nome_capa = uniqid() . "." . $ext_img;
        move_uploaded_file($_FILES['imagem']['tmp_name'], "../uploads/capas/" . $nome_capa);
    }

    // 2. Upload do Material (.ZIP ou .PDF)
    $nome_final_arquivo = "";
    if ($_FILES['arquivo_zip']['tmp_name']) {
        $nome_original = $_FILES['arquivo_zip']['name'];
        $extensao = strtolower(pathinfo($nome_original, PATHINFO_EXTENSION));
        $nome_final_arquivo = "material_" . uniqid() . "." . $extensao;
        
        if (!move_uploaded_file($_FILES['arquivo_zip']['tmp_name'], $pasta_arquivos . $nome_final_arquivo)) {
            die("Erro ao mover o arquivo. Verifique se a pasta uploads/pdfs existe.");
        }
    }

    // 3. Grava no Banco
    try {
        $pdo->beginTransaction();

        $sql = "INSERT INTO apostilas (titulo, descricao, preco, estoque, imagem, arquivo_pdf) 
                VALUES (:t, :d, :p, :e, :img, :arq)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':t' => $titulo, ':d' => $descricao, ':p' => $preco, 
            ':e' => $estoque, ':img' => $nome_capa, ':arq' => $nome_final_arquivo
        ]);

        $id_nova_apostila = $pdo->lastInsertId();

        // REGISTRO NA TABELA MOVIMENTACAO_ESTOQUE (Entrada inicial)
        $sqlMov = "INSERT INTO movimentacao_estoque (apostila_id, tipo, quantidade, data_movimento) 
                   VALUES (?, 'entrada', ?, NOW())";
        $pdo->prepare($sqlMov)->execute([$id_nova_apostila, $estoque]);

        $pdo->commit();
        header("Location: gerenciar_apostilas.php?sucesso=1");
        exit;
    } catch (PDOException $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        die("Erro no Banco: " . $e->getMessage());
    }
}

$apostilas = $pdo->query("SELECT * FROM apostilas ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerenciar Apostilas</title>
    <link rel="stylesheet" href="../assets/style.css">
    <style>
        .admin-layout { display: flex; min-height: 100vh; }
        .sidebar { width: 250px; background: #0a3d62; color: white; padding: 20px; }
        .sidebar a { color: white; display: block; padding: 10px; text-decoration: none; border-radius: 4px; margin-bottom: 5px; }
        .sidebar a:hover { background: #1a5276; }
        .content { flex: 1; padding: 30px; background: #f5f6fa; }
        .form-card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        input, textarea { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 4px; }
        .btn { background: #27ae60; color: white; padding: 12px; border: none; width: 100%; border-radius: 4px; cursor: pointer; font-weight: bold; }
        .badge { padding: 4px 8px; border-radius: 4px; font-size: 11px; color: white; font-weight: bold; }
        .badge-zip { background: #e74c3c; }
        .badge-pdf { background: #f1c40f; color: black; }
        .badge-estoque { background: #3498db; color: white; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: white; border-radius: 8px; overflow: hidden; }
        th, td { padding: 12px; border-bottom: 1px solid #eee; text-align: left; }
        th { background: #0a3d62; color: white; }
    </style>
</head>
<body>

<div class="admin-layout">
    <div class="sidebar">
        <h3 style="text-align: center;">Painel Admin</h3><hr><br>
        <a href="dashboard.php">📊 Dashboard</a>
        <a href="gerenciar_apostilas.php" style="background: #1a5276;">📚 Apostilas</a>
        <a href="vendas.php">💰 Vendas</a>
        <a href="financeiro.php">📉 Financeiro</a>
        <br><hr><br>
        <a href="../logout.php" style="color: #ff7675;">🚪 Sair</a>
    </div>

    <div class="content">
        <?php if(isset($_GET['sucesso'])): ?>
            <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                ✅ Material cadastrado e estoque atualizado com sucesso!
            </div>
        <?php endif; ?>

        <div class="form-card">
            <h2>Cadastrar Novo Material (.ZIP ou .PDF)</h2>
            <form method="POST" enctype="multipart/form-data">
                <input type="text" name="titulo" placeholder="Título do Material" required>
                <textarea name="descricao" placeholder="Descrição detalhada..." required></textarea>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <input type="number" name="preco" step="0.01" placeholder="Preço (Ex: 25.00)" required>
                    <input type="number" name="estoque" placeholder="Quantidade em Estoque" required>
                </div>
                
                <label>Foto da Capa:</label>
                <input type="file" name="imagem" accept="image/*" required>
                
                <label><strong>Arquivo da Apostila (.ZIP ou .PDF):</strong></label>
                <input type="file" name="arquivo_zip" accept=".zip,.pdf" required>
                
                <button type="submit" name="cadastrar" class="btn">🚀 PUBLICAR AGORA</button>
            </form>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Título</th>
                    <th>Formato</th>
                    <th style="text-align: center;">Estoque Disponível</th>
                    <th>Nome do Arquivo</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($apostilas as $a): 
                    $ext = strtolower(pathinfo($a['arquivo_pdf'], PATHINFO_EXTENSION));
                ?>
                <tr>
                    <td><strong><?php echo $a['titulo']; ?></strong></td>
                    <td><span class="badge badge-<?php echo $ext; ?>"><?php echo strtoupper($ext); ?></span></td>
                    <td style="text-align: center;">
                        <span class="badge badge-estoque">
                            <?php echo $a['estoque']; ?> unidades
                        </span>
                    </td>
                    <td style="font-size:11px; color: #666; font-family: monospace;"><?php echo $a['arquivo_pdf']; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>