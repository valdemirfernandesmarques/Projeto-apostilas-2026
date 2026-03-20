<?php
/**
 * ARQUIVO DE CONFIGURAÇÃO E CONEXÃO PDO
 * Este arquivo será incluído em todas as páginas do site.
 */

// 1. Configurações de acesso (Padrão WampServer)
$host = 'localhost';
$db   = 'downloads_dos_concursos';
$user = 'root';
$pass = ''; // No WampServer, por padrão, a senha é vazia

try {
    // 2. Criando a conexão usando PDO (PHP Data Objects)
    // O PDO é mais seguro contra ataques de SQL Injection
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    
    // 3. Configurando para mostrar erros caso algo dê errado no banco
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // 4. Definindo o fuso horário para o Brasil (Importante para os relatórios de vendas)
    date_default_timezone_set('America/Sao_Paulo');

    // 5. Iniciando a sessão global (Para Login e Carrinho)
    if (!isset($_SESSION)) {
        session_start();
    }

} catch (PDOException $e) {
    // Se a conexão falhar, exibe o erro
    die("❌ Erro ao conectar ao banco de dados: " . $e->getMessage());
}
?>