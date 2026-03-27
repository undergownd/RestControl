<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>RestControl</title>

<link rel="stylesheet" href="../style.css">

</head>

<body class="login-body">

<form action="valida_login.php" method="POST" class="login-form">

    <!-- LOGO -->
    <div class="login-logo">
        <img src="../imagens/logo.png" alt="Logo">
    </div>

    <h1>RestControl</h1>

    <input type="text" name="nome" placeholder="Nome">

    <input type="text" name="codigo_usuario" placeholder="Código do usuário" required>

    <input type="password" name="senha" placeholder="Senha" required>

    <button class="login-btn" type="submit" name="acao" value="logar">
        Entrar
    </button>

    <button class="cadastrar-btn" type="submit" name="acao" value="cadastrar">
        Cadastrar
    </button>

</form>

</body>
</html>