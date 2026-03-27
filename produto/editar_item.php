<?php
include_once('../conexao.php');

if(!isset($_GET['id'])){
    die("ID não informado");
}

$id = intval($_GET['id']);

$sql = "SELECT * FROM cardapio_itens WHERE id_item = $id";
$query = mysqli_query($conn, $sql);
$item = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<link rel="stylesheet" href="../style.css">
<title>Editar Item</title>
</head>

<body>

<header>
    <div class="logo">
   <a href="../entrada.php">
    <img src="../imagens/logo-redonda.png" alt="Red Bite Logo"/>

</a>

<a href="listar_itens.php" class="btn voltar">← Voltar</a>

    </div>
</header>


<main>
<div class="container">

<h2>Editar Item</h2>

<div class="form-card">
<form action="atualizar_item.php" method="POST" enctype="multipart/form-data">

<input type="hidden" name="id_item" value="<?php echo $item['id_item']; ?>">

<label>Nome:</label>
<input type="text" name="nome" value="<?php echo $item['nome']; ?>">

<label>Preço:</label>
<input type="number" step="0.01" name="preco" value="<?php echo $item['preco']; ?>">

<label>Categoria:</label>
<select name="id_categoria">
    <option value="1">Comidas</option>
    <option value="2">Bebidas</option>
</select>

<label>Destino:</label>
<select name="destino">
    <option value="cozinha">Cozinha</option>
    <option value="bar">Bar</option>
</select>

<button class="btn">Salvar Alterações</button>

<br><br>

<a href="excluir_item.php?id=<?php echo $item['id_item']; ?>" 
   class="btn excluir"
   onclick="return confirm('Tem certeza que deseja excluir este item?')">
   Excluir Item
</a>

</form>
</div>

</div>
</main>

</body>
</html>