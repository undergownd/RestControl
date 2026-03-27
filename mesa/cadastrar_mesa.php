<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Cadastrar Mesa</title>
<link rel="stylesheet" href="../style.css">
</head>

<body>

<header class="header_cardapio">
    <a href="mesa.php">⬅</a>
    <h2>Cadastrar Mesa</h2>
    <div></div>
</header>

<main class="container">

<div class="form-card">

<form action="/restcontrol_seguranca/mesa/salvar_mesa.php" method="POST">

    <label>Número da Mesa:</label>
    <input type="number" name="numero" required>

    <label>Status:</label>
    <select name="status">
        <option value="livre">Livre</option>
        <option value="ocupada">Ocupada</option>
    </select>

    <button class="btn" type="submit">Cadastrar</button>

</form>

</div>

</main>

</body>
</html>