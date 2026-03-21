<?php 
require_once 'includes/config.php';
include 'includes/header.php'; 
?>

<main class="container" style="display: flex; justify-content: center; align-items: center; min-height: 80vh; padding: 40px 0;">
    
    <div style="background: white; padding: 35px; border-radius: 12px; box-shadow: 0 5px 25px rgba(0,0,0,0.1); width: 100%; max-width: 500px;">
        
        <h2 style="text-align: center; color: #0a3d62; margin-bottom: 10px;">Criar Minha Conta</h2>
        <p style="text-align: center; color: #666; font-size: 14px; margin-bottom: 25px;">Cadastre-se para comprar e baixar suas apostilas imediatamente.</p>

        <?php if(isset($_GET['erro'])): ?>
            <div style="background: #f8d7da; color: #721c24; padding: 12px; border-radius: 6px; margin-bottom: 20px; font-size: 14px; text-align: center;">
                <?php 
                    if($_GET['erro'] == 'email_existe') echo "Este e-mail já está cadastrado!";
                    if($_GET['erro'] == 'senha_curta') echo "A senha deve ter pelo menos 6 caracteres.";
                ?>
            </div>
        <?php endif; ?>

        <form action="includes/processa_cadastro.php" method="POST">
            
            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 8px; font-weight: bold; color: #0a3d62;">Nome Completo</label>
                <input type="text" name="nome" placeholder="Seu nome" required 
                style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; outline: none; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 8px; font-weight: bold; color: #0a3d62;">E-mail</label>
                <input type="email" name="email" placeholder="Seu email" required 
                style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; outline: none; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: bold; color: #0a3d62;">Senha de Acesso</label>
                <input type="password" name="senha" placeholder="Mínimo 6 caracteres" required 
                style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; outline: none; box-sizing: border-box;">
            </div>

            <button type="submit" class="btn" style="width: 100%; font-size: 16px; padding: 15px;">Finalizar Cadastro e Entrar</button>
            
        </form>

        <div style="margin-top: 25px; text-align: center; font-size: 14px; border-top: 1px solid #eee; padding-top: 20px;">
            Já possui uma conta? <a href="login.php" style="color: #0a3d62; font-weight: bold; text-decoration: none;">Fazer Login</a>
        </div>

    </div>

</main>

<?php include 'includes/footer.php'; ?>