<?php
require_once '../includes/config.php';
require_once 'admin_check.php';

// --- LÓGICA PARA CADASTRAR NOVA APOSTILA ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cadastrar'])) {
    $titulo    = $_POST['titulo'];
    $descricao = $_POST['descricao'];
    $preco     = $_POST['preco'];
    $estoque   = $_POST['estoque'];

    // Tratamento de Upload da Imagem
    $nome_imagem = $_FILES['imagem']['name'];
    $tmp_imagem  = $_FILES['imagem']['tmp_name'];
    $ext_imagem  = pathinfo($nome_imagem, PATHINFO_EXTENSION);
    $novo_nome_img = uniqid() . "." . $ext_imagem;
    move_uploaded_file($tmp_imagem, "../uploads/capas/" . $novo_nome_img);

    // Tratamento de Upload do PDF
    $nome_pdf = $_FILES['pdf']['name'];
    $tmp_pdf  = $_FILES['pdf']['tmp_name'];
    $novo_nome_pdf = "pdf_" . uniqid() . ".pdf";
    move_uploaded_file($tmp_pdf, "../uploads/pdfs/" . $novo_nome_pdf);

    // Insere no Banco de Dados
    $sql = "INSERT INTO apostilas (titulo, descricao, preco, estoque, imagem, arquivo_pdf) 
            VALUES (:t, :d, :p, :e, :img, :pdf)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':t' => $titulo, ':d' => $descricao, ':p' => $preco, 
        ':e' => $estoque, ':img' => $novo_nome_img, ':pdf' => $novo_nome_pdf
    ]);

    header("Location: gerenciar_apostilas.php?sucesso=1");
    exit;
}

// Busca apostilas já cadastradas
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
        input, textarea { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 10px; overflow: hidden; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #0a3d62; color: white; }
    </style>
</head>
<body>

<div class="admin-layout">
    <div class="sidebar">
        <h3>Menu Admin</h3>
        <hr><br>
        <a href="dashboard.php">📊 Dashboard</a>
        <a href="gerenciar_apostilas.php" style="background: #27ae60;">📚 Gerenciar Apostilas</a>
        <a href="vendas.php">💰 Vendas Realizadas</a>
        <a href="../logout.php">🚪 Sair</a>
    </div>

    <div class="content">
        <h1 style="color: #0a3d62;">Gerenciar Apostilas</h1>
        
        <!-- Formulário de Upload -->
        <div class="form-cadastro">
            <h3>Cadastrar Nova Apostila</h3>
            <form method="POST" enctype="multipart/form-data">
                <input type="text" name="titulo" placeholder="Título do Concurso (Ex: INSS 2026)" required>
                <textarea name="descricao" placeholder="Descrição da apostila..." rows="4" required></textarea>
                <div style="display: flex; gap: 20px;">
                    <input type="number" name="preco" step="0.01" placeholder="Preço (Ex: 49.90)" required>
                    <input type="number" name="estoque" placeholder="Quantidade em Estoque" required>
                </div>
                
                <label>Imagem de Capa (JPG/PNG):</label>
                <input type="file" name="imagem" accept="image/*" required>

                <label>Arquivo da Apostila (PDF):</label>
                <input type="file" name="pdf" accept="application/pdf" required>

                <button type="submit" name="cadastrar" class="btn" style="margin-top: 10px;">🚀 Publicar Apostila</button>
            </form>
        </div>

        <!-- Lista de Apostilas -->
        <h3>Apostilas no Site</h3>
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
                    <td><img src="../uploads/capas/<?php echo $a['imagem']; ?>" width="50"></td>
                    <td><?php echo $a['titulo']; ?></td>
                    <td>R$ <?php echo number_format($a['preco'], 2, ',', '.'); ?></td>
                    <td><?php echo $a['estoque']; ?></td>
                    <td>
                        <a href="excluir.php?id=<?php echo $a['id']; ?>" style="color: red; text-decoration: none; font-size: 12px;">Excluir</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>