<?php
require_once 'includes/config.php';
$termo_busca = isset($_GET['busca']) ? trim($_GET['busca']) : '';

// AJUSTE: Adicionada a condição 'estoque > 0' em ambas as consultas
if (!empty($termo_busca)) {
    // Busca apenas materiais com estoque positivo que batem com o termo
    $sql = "SELECT * FROM apostilas WHERE (titulo LIKE :termo OR descricao LIKE :termo) AND estoque > 0 ORDER BY id DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':termo' => '%' . $termo_busca . '%']);
} else {
    // Lista todos os materiais que possuem estoque positivo
    $sql = "SELECT * FROM apostilas WHERE estoque > 0 ORDER BY id DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
}
$apostilas = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'includes/header.php';
?>

<section class="banner" style="background: linear-gradient(135deg, #0a3d62 0%, #3c6382 100%); color: white; padding: clamp(30px, 8vw, 60px) 20px; text-align: center;">
    <div class="container" style="max-width: 1200px; margin: 0 auto;">
        <?php if (!empty($termo_busca)): ?>
            <h1 style="font-size: clamp(1.5rem, 5vw, 2rem);">Resultados para: "<?php echo htmlspecialchars($termo_busca); ?>"</h1>
            <p style="opacity: 0.9;">Encontramos <?php echo count($apostilas); ?> material(is) disponível(is).</p>
            <a href="index.php" style="color: #2ecc71; font-weight: bold; text-decoration: underline; font-size: 14px;">Ver todos</a>
        <?php else: ?>
            <h1 style="font-size: clamp(1.8rem, 6vw, 2.8rem); margin-bottom: 10px; font-weight: 800;">Materiais para Concursos 2026</h1>
            <p style="font-size: 1.1rem; opacity: 0.85;">Estude com foco, qualidade e aprovação garantida.</p>
        <?php endif; ?>
    </div>
</section>

<main class="container" style="max-width: 1200px; margin: 0 auto; padding: 20px;">
    
    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 20px; margin-bottom: 30px; border-bottom: 2px solid #eee; padding-bottom: 15px; flex-wrap: wrap; gap: 10px;">
        <h2 style="color: #0a3d62; margin: 0; font-size: 20px;">📚 Catálogo de Materiais</h2>
        <span style="font-size: 13px; color: #777;">Exibindo <?php echo count($apostilas); ?> item(ns)</span>
    </div>

    <div class="grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 25px;">
        <?php if (count($apostilas) > 0): ?>
            <?php foreach ($apostilas as $item): ?>
                <div class="card" style="background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border: 1px solid #f0f0f0; display: flex; flex-direction: column;">
                    
                    <div style="aspect-ratio: 3/4; overflow: hidden; background: #fafafa;">
                        <img src="uploads/capas/<?php echo $item['imagem']; ?>" 
                             alt="<?php echo $item['titulo']; ?>" 
                             style="width: 100%; height: 100%; object-fit: cover; transition: 0.4s;"
                             onmouseover="this.style.transform='scale(1.05)'" 
                             onmouseout="this.style.transform='scale(1)'">
                    </div>
                    
                    <div style="padding: 18px; display: flex; flex-direction: column; flex-grow: 1;">
                        <h3 style="margin: 0 0 10px 0; font-size: 17px; color: #0a3d62; min-height: 42px; line-height: 1.3;">
                            <?php echo $item['titulo']; ?>
                        </h3>
                        
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; margin-top: auto;">
                            <p style="font-size: 22px; color: #27ae60; font-weight: 800; margin: 0;">
                                <small style="font-size: 12px; font-weight: 400; color: #888;">R$</small> <?php echo number_format($item['preco'], 2, ',', '.'); ?>
                            </p>
                        </div>

                        <?php /* Como filtramos no SQL, aqui sempre terá estoque, mas mantemos a lógica por segurança */ ?>
                        <a href="produto.php?id=<?php echo $item['id']; ?>" class="btn" style="display: block; text-align: center; text-decoration: none; padding: 12px; border-radius: 6px; font-size: 15px; font-weight: bold; background: #0a3d62; color: white;">
                            Ver Detalhes
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div style="grid-column: 1/-1; text-align: center; padding: 60px 20px;">
                <h3 style="color: #666;">No momento não há materiais disponíveis para este termo ou em estoque.</h3>
                <a href="index.php" style="color: #27ae60; font-weight: bold;">Ver todos os materiais</a>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php include 'includes/footer.php'; ?>