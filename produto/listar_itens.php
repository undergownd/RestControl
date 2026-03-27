<?php
include_once('../conexao.php');

$busca = isset($_GET['busca']) ? $_GET['busca'] : '';

$sql = "SELECT i.*, c.nome as categoria
        FROM cardapio_itens i
        JOIN cardapio_categorias c 
        ON i.id_categoria = c.id_categoria";

if($busca != ''){
    $sql .= " WHERE i.nome LIKE '%$busca%'";
}

$sql .= " ORDER BY i.id_item";

$query = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<link rel="stylesheet" href="../style.css">
<title>Listar Itens</title>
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

<h2>Itens do Cardápio</h2>

<div class="topo">
    <a href="cadastrar_item.php" class="btn">+ Novo Item</a>
</div>

<form method="GET" class="busca">
    <input type="text" name="busca" placeholder="Buscar produto...">
    <button class="btn">Pesquisar</button>
</form>

<table>
<tr>
    <th>ID</th>
    <th>Nome</th>
    <th>Preço</th>
    <th>Categoria</th>
    <th>Destino</th>
    <th>Ações</th>
</tr>

<?php while($dados = mysqli_fetch_assoc($query)){ ?>
<tr>
    <td><?php echo $dados['id_item']; ?></td>
    <td><?php echo $dados['nome']; ?></td>
    <td>R$ <?php echo number_format($dados['preco'],2,',','.'); ?></td>
    <td><?php echo $dados['categoria']; ?></td>
    <td><?php echo $dados['destino']; ?></td>
    <td>
        <a class="editar" href="editar_item.php?id=<?php echo $dados['id_item']; ?>">
            Editar
        </a>
    </td>
</tr>
<?php } ?>

</table>

</div>
</main>

</body>
</html>