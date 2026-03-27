<?php
include_once('../conexao.php');

$id = $_GET['id'];

$sql = "SELECT * FROM mesas WHERE id_mesa = $id";
$query = mysqli_query($conn, $sql);
$mesa = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Editar Mesa</title>
<link rel="stylesheet" href="../style.css">
</head>

<body>

<header class="header_cardapio">
    <a href="mesas.php">⬅</a>
    <h2>Editar Mesa</h2>
    <div></div>
</header>

<main class="container">

<div class="form-card">

<form action="atualizar_mesa.php" method="POST">

    <input type="hidden" name="id_mesa" value="<?php echo $mesa['id_mesa']; ?>">

    <label>Número da Mesa:</label>
    <input type="number" name="numero" value="<?php echo $mesa['numero']; ?>" required>

    <label>Status:</label>
    <select name="status">
        <option value="livre" <?php if($mesa['status']=="livre") echo "selected"; ?>>Livre</option>
        <option value="ocupada" <?php if($mesa['status']=="ocupada") echo "selected"; ?>>Ocupada</option>
    </select>

    <button class="btn" type="submit">Salvar Alterações</button>

</form>

</div>

</main>

</body>
</html>