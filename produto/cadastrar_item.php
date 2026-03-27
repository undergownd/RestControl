<?php
include_once('../conexao.php');

$sql = "SELECT * FROM cardapio_categorias ORDER BY ordem";
$query = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<link rel="stylesheet" href="../style.css">
<title>Cadastrar Item</title>
</head>

<body>

<header>
    <div class="logo">
   <a href="../entrada.php">
    <img src="../imagens/logo-redonda.png" alt="Red Bite Logo"/>

</a>

    </div>
</header>

<main>
<div class="container">

<h2>Cadastrar Item</h2>

<div class="form-card">
<form action="salvar_item.php" method="POST" enctype="multipart/form-data">

<label>Nome:</label>
<input type="text" name="nome" required>

<label>Preço:</label>
<input type="number" step="0.01" name="preco" required>

<label>Categoria:</label>
<select name="id_categoria" required>
    <option value="">Selecione</option>
    <?php while($cat = mysqli_fetch_assoc($query)){ ?>
        <option value="<?php echo $cat['id_categoria']; ?>">
            <?php echo $cat['nome']; ?>
        </option>
    <?php } ?>
</select>

<label>Destino:</label>
<select name="destino">
    <option value="cozinha">Cozinha</option>
    <option value="bar">Bar</option>
</select>

<button class="btn">Cadastrar</button>

</form>
</div>

</div>
</main>

</body>
</html>