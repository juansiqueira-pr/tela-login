<?php
session_start();

$mensagem = '';
$mensagem1 = '';

// Só processa o login se o formulário foi enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email_login = $_POST['email'] ?? '';
    $senha_login = $_POST['senha'] ?? '';

    // 1. Verifica se existe usuário cadastrado na sessão (não definido ou vazio)
    if ($email_login === $_SESSION['email'] && $senha_login === $_SESSION['senha']) {
        header("Location: confirmacao.php");
        exit;
    }
    // 2. Verifica se email e senha estão corretos
    elseif ($email_login !== $_SESSION['email'] || $senha_login !== $_SESSION['senha']) {
        if($email_login === $_SESSION['email']) {
            $mensagem = 'Dados incorretos. Tente novamente.';
        } else {
            $mensagem = "Usuário não cadastrado. Por favor, cadastre-se primeiro.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tela Login</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <main>
        <div class="login">
            <h1>Login</h1><br><br>
            <form method="POST" action="login.php">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required><br>

                <label for="senha">Senha:</label>
                <input type="password" id="senha" name="senha" required><br>

                <a href="cadastrof.php">Cadastre-se</a><br><br>

                <input type="submit" class="button" value="Entrar">
            </form>
            <p class="mensagem"><?php echo $mensagem1; ?></p>
            <p class="mensagem"><?php echo $mensagem; ?></p>
        </div>
    </main>
</body>
</html>