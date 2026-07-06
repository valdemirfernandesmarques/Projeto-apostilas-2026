<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/style.css">
    <title>Apostilas 2026 - O seu futuro começa aqui</title>
</head>
<body style="background-color: #f5f6fa; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
    
    <header style="background: #0a3d62; color: white; padding: 8px 0; position: sticky; top: 0; z-index: 1000; box-shadow: 0 2px 15px rgba(0,0,0,0.2);">
        <div class="container" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; max-width: 1200px; margin: 0 auto; padding: 0 15px;">
            
            <h1 style="margin: 0; font-size: 20px; flex-shrink: 0;">
                <a href="index.php" style="color: white; text-decoration: none; display: flex; align-items: center; gap: 8px;">
                    <img src="assets/img/logo-oficial.jpeg" 
                         alt="Logo Downloads das Apostilas" 
                         style="height: 45px; width: auto; object-fit: contain; border-radius: 50%;">
                    <span style="font-weight: bold; font-size: 18px;">Downloads das Apostilas</span>
                </a>
            </h1>

            <form action="index.php" method="GET" style="flex: 1; max-width: 400px; display: flex; box-shadow: 0 2px 5px rgba(0,0,0,0.1); border-radius: 25px; overflow: hidden; min-width: 250px;">
                <input type="text" name="busca" placeholder="Pesquisar apostila..." 
                        value="<?php echo isset($_GET['busca']) ? htmlspecialchars($_GET['busca']) : ''; ?>"
                        style="width: 100%; padding: 8px 15px; border: none; outline: none; font-size: 13px;">
                <button type="submit" style="padding: 8px 15px; border: none; background: #27ae60; color: white; cursor: pointer; font-size: 14px;">
                    🔍
                </button>
            </form>
            
            <nav style="display: flex; align-items: center; gap: 15px; flex-shrink: 0;">
                <a href="index.php" style="color: white; text-decoration: none; font-size: 13px; font-weight: 500;">Início</a>
                <a href="minha-conta.php" style="color: white; text-decoration: none; font-size: 13px; font-weight: 500;">Meus Downloads</a>
                
                <?php if(isset($_SESSION['usuario_id'])): ?>
                    <div style="display: flex; align-items: center; gap: 8px; background: rgba(255,255,255,0.1); padding: 4px 12px; border-radius: 20px;">
                        <span style="font-size: 12px; color: #fff;">
                            👤 <?php echo explode(' ', $_SESSION['usuario_nome'])[0]; ?>
                        </span>
                        <a href="logout.php" style="color: #ff7675; text-decoration: none; font-size: 11px; font-weight: bold; border-left: 1px solid rgba(255,255,255,0.3); padding-left: 8px;">SAIR</a>
                    </div>
                <?php else: ?>
                    <a href="login.php" style="background: #27ae60; color: white; padding: 6px 15px; border-radius: 5px; text-decoration: none; font-weight: bold; font-size: 13px; transition: 0.3s;">Entrar</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>