<?php 
    session_start();

    $nome = $_POST["nome"]  ?? '';
    $email = $_POST["email"] ?? '';
    $senha = $_POST["senha"] ?? '';
    $usuario = ($nome && $email && $senha);
    $mensagem = '';

    // Verifica se já existe usuário cadastrado na sessão
    if (isset($_SESSION['email']) && $_SESSION['email'] === $email) {
        // Usuário já cadastrado, redireciona para confirmação com mensagem
        header("Location: cadastrof.php?ja_cadastrado=1");
        exit;
    }

    

    if ($usuario) {
        $_SESSION['nome'] = $nome;
        $_SESSION['email'] = $email;
        $_SESSION['senha'] = $senha;
        header("Location: login.php");
        exit;
    } else {
        header("Location: cadastrof.php");
        exit;
    }
?>