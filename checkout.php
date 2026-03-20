<?php
// 1. Inclui a configuração e conexão com o banco
require_once 'includes/config.php';

// 2. Proteção: O usuário precisa estar logado para comprar
if (!isset($_SESSION['usuario_id'])) {
    // Salva o ID da apostila para retornar após o login
    if (isset($_GET['id'])) {
        $_SESSION['retorno_checkout'] = $_GET['id'];
    }
    header("Location: login.php?aviso=faca_login_para_comprar");
    exit;
}

// 3. Verifica se o ID da apostila foi passado na URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id_apostila = $_GET['id'];

// 4. Busca os dados da apostila para o resumo do pedido
$sql = "SELECT * FROM apostilas WHERE id = :id AND ativo = TRUE LIMIT 1";
$stmt = $pdo->prepare($sql);
$stmt->bindParam(':id', $id_apostila);
$stmt->execute();
$apostila = $stmt->fetch(PDO::FETCH_ASSOC);

// 5. Se não encontrar a apostila ou não houver estoque
if (!$apostila || $apostila['estoque'] <= 0) {
    header("Location: index.php?erro=produto_indisponivel");
    exit;
}

// 6. Inclui o cabeçalho visual
include 'includes/header.php';
?>

<main class="container" style="margin-top: 40px; margin-bottom: 50px;">
    <h2 style="color: #0a3d62; text-align: center; margin-bottom: 30px;">Finalizar Pedido</h2>

    <div style="display: flex; flex-wrap: wrap; gap: 30px; justify-content: center;">
        
        <!-- RESUMO DO PEDIDO -->
        <div style="flex: 1; min-width: 320px; background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); height: fit-content;">
            <h3 style="border-bottom: 2px solid #f5f6fa; padding-bottom: 10px; margin-bottom: 20px;">Item selecionado</h3>
            
            <div style="display: flex; gap: 15px; align-items: center;">
                <img src="uploads/capas/<?php echo $apostila['imagem']; ?>" 
                     style="width: 80px; border-radius: 5px;" 
                     onerror="this.src='https://via.placeholder.com/80x100?text=PDF'">
                <div>
                    <h4 style="margin: 0;"><?php echo $apostila['titulo']; ?></h4>
                    <p style="color: #27ae60; font-weight: bold; font-size: 1.2rem; margin-top: 5px;">
                        R$ <?php echo number_format($apostila['preco'], 2, ',', '.'); ?>
                    </p>
                </div>
            </div>

            <div style="margin-top: 25px; background: #f9f9f9; padding: 15px; border-radius: 5px;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                    <span>Subtotal:</span>
                    <span>R$ <?php echo number_format($apostila['preco'], 2, ',', '.'); ?></span>
                </div>
                <div style="display: flex; justify-content: space-between; font-weight: bold; font-size: 1.1rem; color: #0a3d62; border-top: 1px solid #ddd; padding-top: 10px;">
                    <span>Total a pagar:</span>
                    <span>R$ <?php echo number_format($apostila['preco'], 2, ',', '.'); ?></span>
                </div>
            </div>
        </div>

        <!-- FORMULÁRIO DE PAGAMENTO -->
        <div style="flex: 1; min-width: 320px; background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
            <h3 style="border-bottom: 2px solid #f5f6fa; padding-bottom: 10px; margin-bottom: 20px;">Forma de Pagamento</h3>
            
            <!-- O formulário aponta para o próximo arquivo que criaremos -->
            <form action="processa_pagamento.php" method="POST">
                <input type="hidden" name="apostila_id" value="<?php echo $apostila['id']; ?>">
                <input type="hidden" name="valor_total" value="<?php echo $apostila['preco']; ?>">
                
                <div style="margin-bottom: 15px;">
                    <label style="display: flex; align-items: center; gap: 10px; padding: 15px; border: 1px solid #ddd; border-radius: 8px; cursor: pointer;">
                        <input type="radio" name="metodo" value="pix" checked>
                        <span><strong>⚡ PIX</strong> (Liberação na hora)</span>
                    </label>
                </div>

                <div style="margin-bottom: 15px;">
                    <label style="display: flex; align-items: center; gap: 10px; padding: 15px; border: 1px solid #ddd; border-radius: 8px; cursor: pointer;">
                        <input type="radio" name="metodo" value="cartao">
                        <span><strong>💳 Cartão</strong> (Crédito ou Débito)</span>
                    </label>
                </div>

                <div style="margin-bottom: 25px;">
                    <label style="display: flex; align-items: center; gap: 10px; padding: 15px; border: 1px solid #ddd; border-radius: 8px; cursor: pointer;">
                        <input type="radio" name="metodo" value="boleto">
                        <span><strong>📄 Boleto</strong> (Aprovação em 24h)</span>
                    </label>
                </div>

                <button type="submit" class="btn" style="width: 100%; font-size: 1.1rem; padding: 15px;">
                    ✅ FINALIZAR COMPRA
                </button>
            </form>

            <p style="text-align: center; font-size: 11px; color: #999; margin-top: 15px; text-transform: uppercase;">
                🔒 Pagamento processado em ambiente seguro
            </p>
        </div>

    </div>
</main>

<?php 
// Inclui o rodapé
include 'includes/footer.php'; 
?>