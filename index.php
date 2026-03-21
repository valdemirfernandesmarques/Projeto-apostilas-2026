<?php
// 1. Inclui a conexão com o banco de dados
require_once 'includes/config.php';

// 2. LÓGICA DE BUSCA: Verifica se o usuário digitou algo na barra de pesquisa
$termo_busca = isset($_GET['busca']) ? trim($_GET['busca']) : '';

if (!empty($termo_busca)) {
    // Busca por título ou descrição que contenha a palavra digitada
    $sql = "SELECT * FROM apostilas WHERE titulo LIKE :termo OR descricao LIKE :termo ORDER BY id DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':termo' => '%' . $termo_busca . '%']);
} else {
    // Busca padrão (todas as apostilas)
    $sql = "SELECT * FROM apostilas ORDER BY id DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
}

$apostilas = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 3. Inclui o Cabeçalho (Header)
include 'includes/header.php';
?>

<!-- BANNER DINÂMICO DE BOAS-VINDAS -->
<section class="banner" style="background: linear-gradient(135deg, #0a3d62 0%, #3c6382 100%); color: white; padding: 60px 0; text-align: center;">
    <div class="container">
        <?php if (!empty($termo_busca)): ?>
            <h1 style="font-size: 2rem;">Resultados para: "<?php echo htmlspecialchars($termo_busca); ?>"</h1>
            <p style="font-size: 1.1rem; opacity: 0.9;">Encontramos <?php echo count($apostilas); ?> material(is) disponível(is).</p>
            <a href="index.php" style="color: #27ae60; font-weight: bold; text-decoration: underline; font-size: 14px;">Limpar pesquisa e ver todos</a>
        <?php else: ?>
            <h1 style="font-size: 2.8rem; margin-bottom: 10px; font-weight: 800;">Materiais para Concursos 2026</h1>
            <p style="font-size: 1.2rem; opacity: 0.85;">Estude com foco, qualidade e aprovação garantida.</p>
        <?php endif; ?>
    </div>
</section>

<!-- CONTEÚDO PRINCIPAL -->
<main class="container" style="padding-bottom: 60px;">
    
    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 40px; margin-bottom: 30px; border-bottom: 2px solid #eee; padding-bottom: 15px;">
        <h2 style="color: #0a3d62; margin: 0; font-size: 24px;">📚 Catálogo de Materiais</h2>
        <span style="font-size: 14px; color: #777; font-weight: 500;">Exibindo <?php echo count($apostilas); ?> item(ns)</span>
    </div>

    <div class="grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 30px;">
        <?php if (count($apostilas) > 0): ?>
            
            <?php foreach ($apostilas as $item): ?>
                <div class="card" style="background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.06); transition: transform 0.3s; border: 1px solid #f0f0f0;">
                    
                    <!-- Capa da Apostila -->
                    <div style="height: 380px; overflow: hidden; background: #fafafa; border-bottom: 1px solid #eee;">
                        <img src="uploads/capas/<?php echo $item['imagem']; ?>" 
                             alt="<?php echo $item['titulo']; ?>" 
                             style="width: 100%; height: 100%; object-fit: cover; transition: 0.5s;"
                             onmouseover="this.style.transform='scale(1.05)'" 
                             onmouseout="this.style.transform='scale(1)'"
                             onerror="this.src='https://via.placeholder.com/300x400?text=Apostila+PDF'">
                    </div>
                    
                    <!-- Informações do Card -->
                    <div style="padding: 22px;">
                        <h3 style="margin: 0 0 12px 0; font-size: 19px; color: #0a3d62; min-height: 48px; line-height: 1.3;">
                            <?php echo $item['titulo']; ?>
                        </h3>
                        
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                            <p class="preco" style="font-size: 26px; color: #27ae60; font-weight: 800; margin: 0;">
                                <small style="font-size: 14px; font-weight: 400; color: #888;">R$</small> <?php echo number_format($item['preco'], 2, ',', '.'); ?>
                            </p>
                            
                            <!-- Gatilho de Escassez UX -->
                            <?php if ($item['estoque'] > 0 && $item['estoque'] <= 5): ?>
                                <span style="background: #fff0f0; color: #d63031; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: bold; border: 1px solid #ffcccc;">
                                    🔥 SÓ RESTAM <?php echo $item['estoque']; ?>
                                </span>
                            <?php elseif ($item['estoque'] > 0): ?>
                                <span style="color: #27ae60; font-size: 12px; font-weight: 600;">✅ Em estoque</span>
                            <?php endif; ?>
                        </div>

                        <?php if ($item['estoque'] > 0): ?>
                            <a href="produto.php?id=<?php echo $item['id']; ?>" class="btn" style="display: block; text-align: center; text-decoration: none; padding: 14px; border-radius: 8px; font-size: 16px; font-weight: bold; transition: 0.3s; background: #0a3d62;">
                                Ver Detalhes
                            </a>
                        <?php else: ?>
                            <button class="btn" style="width: 100%; background: #bdc3c7; cursor: not-allowed; border: none; padding: 14px; border-radius: 8px; color: white;" disabled>Esgotado</button>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>

        <?php else: ?>
            <!-- MENSAGEM CASO NÃO ENCONTRE NADA -->
            <div style="grid-column: 1/-1; text-align: center; padding: 100px 20px; background: white; border-radius: 15px; border: 2px dashed #ddd;">
                <img src="https://cdn-icons-png.flaticon.com/512/6134/6134065.png" width="120" style="opacity: 0.2; margin-bottom: 20px;">
                <h3 style="color: #666;">Ops! Não encontramos o material que você buscou.</h3>
                <p style="color: #999; margin-bottom: 25px;">Tente pesquisar por outros termos ou veja nosso catálogo completo.</p>
                <a href="index.php" class="btn" style="background: #27ae60; display: inline-block; padding: 12px 30px; border-radius: 5px; text-decoration: none; font-weight: bold;">Ver Catálogo Completo</a>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php 
// 4. Inclui o Rodapé (Footer)
include 'includes/footer.php'; 
?>