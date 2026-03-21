<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome  = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    // 1. Validação simples de senha
    if (strlen($senha) < 6) {
        header("Location: ../cadastro.php?erro=senha_curta");
        exit;
    }

    // 2. Verifica se o e-mail já existe
    $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = :e");
    $stmt->execute([':e' => $email]);
    if ($stmt->fetch()) {
        header("Location: ../cadastro.php?erro=email_existe");
        exit;
    }

    // 3. Insere o novo usuário (tipo 'cliente')
    try {
        $sql = "INSERT INTO usuarios (nome, email, senha, tipo) VALUES (:n, :e, :s, 'cliente')";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':n' => $nome,
            ':e' => $email,
            ':s' => $senha 
        ]);

        $usuario_id = $pdo->lastInsertId();

        // 4. UX: Loga o usuário automaticamente após o cadastro com SESSÃO COMPLETA
        $_SESSION['usuario_id']    = $usuario_id;
        $_SESSION['usuario_nome']  = $nome;
        $_SESSION['usuario_email'] = $email; // AJUSTE AQUI: Agora o erro de "Undefined key" some
        $_SESSION['usuario_tipo']  = 'cliente';

        // 5. Redireciona: Se ele veio do checkout, volta pra lá. Senão, vai pra home.
        if (isset($_SESSION['retorno_checkout'])) {
            $id_apo = $_SESSION['retorno_checkout'];
            unset($_SESSION['retorno_checkout']);
            header("Location: ../checkout.php?id=" . $id_apo);
        } else {
            header("Location: ../index.php?sucesso=cadastro");
        }
        exit;

    } catch (PDOException $e) {
        die("Erro ao cadastrar: " . $e->getMessage());
    }
}