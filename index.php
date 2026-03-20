<?php
// 1. Inclui a conexão com o banco de dados
require_once 'includes/config.php';

// 2. Busca as apostilas no banco de dados (Apenas as que estão ATIVAS)
$sql = "SELECT * FROM apostilas WHERE ativo = TRUE ORDER BY id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$apostilas = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 3. Inclui o Cabeçalho (Header)
include 'includes/header.php';
?>

<!-- BANNER PRINCIPAL -->
<section class="banner">
    <div class="container">
        <h1>Apostilas para Concursos Públicos</h1>
        <p>Estude com material de qualidade, atualizado e em formato PDF.</p>
    </div>
</section>

<!-- CONTEÚDO PRINCIPAL -->
<main class="container">
    <h2 style="margin-top: 40px; color: #0a3d62;">Materiais Disponíveis</h2>

    <div class="grid">
        <?php if (count($apostilas) > 0): ?>
            
            <?php foreach ($apostilas as $item): ?>
                <div class="card">
                    <!-- Mostra a imagem da apostila ou uma padrão se não existir -->
                    <img src="uploads/capas/<?php echo $item['imagem']; ?>" alt="<?php echo $item['titulo']; ?>" onerror="this.src='https://via.placeholder.com/300x200?text=Apostila'">
                    
                    <h3><?php echo $item['titulo']; ?></h3>
                    
                    <p class="preco">R$ <?php echo number_format($item['preco'], 2, ',', '.'); ?></p>
                    
                    <p style="font-size: 13px; color: #666; margin-bottom: 15px;">
                        <?php echo ($item['estoque'] > 0) ? "Disponível em estoque" : "<span style='color:red;'>Esgotado</span>"; ?>
                    </p>

                    <?php if ($item['estoque'] > 0): ?>
                        <a href="produto.php?id=<?php echo $item['id']; ?>" class="btn">Ver Detalhes</a>
                    <?php else: ?>
                        <button class="btn" style="background: #ccc; cursor: not-allowed;" disabled>Indisponível</button>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>

        <?php else: ?>
            <p style="text-align: center; margin-top: 50px;">Ainda não há apostilas cadastradas.</p>
        <?php endif; ?>
    </div>
</main>

<?php 
// 4. Inclui o Rodapé (Footer)
include 'includes/footer.php'; 
?>