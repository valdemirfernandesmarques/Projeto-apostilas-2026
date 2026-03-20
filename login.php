<?php 
require_once 'includes/config.php';
include 'includes/header.php'; 
?>

<main class="container" style="display: flex; justify-content: center; align-items: center; min-height: 70vh;">
    
    <div style="background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); width: 100%; max-width: 400px; margin-top: 40px;">
        
        <h2 style="text-align: center; color: #0a3d62; margin-bottom: 25px;">Acessar Conta</h2>

        <?php if(isset($_GET['erro'])): ?>
            <div style="background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 15px; font-size: 14px; text-align: center;">
                <?php 
                    if($_GET['erro'] == 1) echo "Senha incorreta!";
                    if($_GET['erro'] == 2) echo "E-mail não encontrado!";
                ?>
            </div>
        <?php endif; ?>

        <form action="includes/login_sistema.php" method="POST">
            
            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #0a3d62;">E-mail</label>
                <input type="email" name="email" placeholder="admin@apostilas2026.com" required 
                style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; outline: none;">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #0a3d62;">Senha</label>
                <input type="password" name="senha" placeholder="Sua senha" required 
                style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; outline: none;">
            </div>

            <button type="submit" class="btn" style="width: 100%; font-size: 16px;">Entrar</button>
            
        </form>

        <div style="margin-top: 20px; text-align: center; font-size: 14px;">
            <a href="recuperar_senha.php" style="color: #0a3d62; text-decoration: none;">Esqueceu a senha?</a>
            <p style="margin-top: 10px;">Ainda não tem conta? <a href="cadastro.php" style="color: #27ae60; font-weight: bold; text-decoration: none;">Cadastre-se aqui</a></p>
        </div>

    </div>

</main>

<?php include 'includes/footer.php'; ?>