<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <main>
        <div class="principal">
            <?php
                session_start();
                $mensagem = "";

                if (isset($_SESSION['nome'])) {
                    $nome = $_SESSION['nome'];
                    echo $mensagem = "<h1>Bem-vindo, $nome!</h1>";
                    echo $mensagem = "<p>Seu cadastro foi realizado com sucesso.</p>";
                    echo $mensagem = "<p><strong>Email:</strong> " . $_SESSION['email'] . "</p>";
                    echo $mensagem = "<p><strong>Senha:</strong> " . $_SESSION['senha'] . "</p>";
                } else {
                    echo "<p>Nenhum usuário cadastrado.</p>";
                }
            ?>

            <h1><a href="login.php">Voltar</a></h1>
        </div>
    </main>

</body>
</html>

