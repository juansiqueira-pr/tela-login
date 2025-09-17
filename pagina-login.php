<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tela Login</title>
    <link rel="stylesheet" href="styles.css">
    <link href="login.php">
</head>
<body>
    <h1>Login</h1>
    <form method="POST" action="login.php">
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required><br><br>

        <label for="senha">Senha:</label>
        <input type="password" id="senha" name="senha" required><br>

        <a href="exerc04.html">Cadastre-se</a><br><br>

        <input type="submit" value="Entrar">
    </form>
    <p class="mensagem"><?php echo $mensagem; ?></p>

</body>
</html>